<?php

namespace App\Util;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

/**
 * URL 辅助类
 * 
 * 模仿 Laravel 的 URL 类，提供 URL 生成和操作功能
 * 使用 Symfony 的 UrlGeneratorInterface
 */
class Url
{
    private static ?Url $instance = null;

    public function __construct(
        private RequestStack $requestStack,
        #[Autowire(service: 'router')]
        private UrlGeneratorInterface $urlGenerator,
    ) {
        self::$instance = $this;
    }

    /**
     * 生成路由的绝对 URL
     *
     * @param string $route 路由名称
     * @param array $parameters 路由参数
     * @param int $referenceType URL 类型（绝对/相对）
     * @return string
     */
    public function to(string $route, array $parameters = [], int $referenceType = UrlGeneratorInterface::ABSOLUTE_URL): string
    {
        return $this->urlGenerator->generate($route, $parameters, $referenceType);
    }

    /**
     * 生成绝对 URL（别名）
     *
     * @param string $route 路由名称
     * @param array $parameters 路由参数
     * @return string
     */
    public function full(string $route, array $parameters = []): string
    {
        return $this->to($route, $parameters, UrlGeneratorInterface::ABSOLUTE_URL);
    }

    /**
     * 生成相对 URL
     *
     * @param string $route 路由名称
     * @param array $parameters 路由参数
     * @return string
     */
    public function relative(string $route, array $parameters = []): string
    {
        return $this->to($route, $parameters, UrlGeneratorInterface::ABSOLUTE_PATH);
    }

    /**
     * 生成当前请求的完整 URL
     *
     * @return string
     */
    public function current(): string
    {
        $request = $this->requestStack->getCurrentRequest();
        return $request?->getUri() ?? '';
    }

    /**
     * 生成当前请求的路径
     *
     * @return string
     */
    public function currentPath(): string
    {
        $request = $this->requestStack->getCurrentRequest();
        return $request?->getPathInfo() ?? '';
    }

    /**
     * 获取基础 URL（不含路径）
     *
     * @return string
     */
    public function base(): string
    {
        $request = $this->requestStack->getCurrentRequest();
        if ($request === null) {
            return $_ENV['DEFAULT_URI'] ?? 'http://localhost';
        }
        return $request->getSchemeAndHttpHost();
    }

    /**
     * 将相对路径转换为完整 URL（静态资源路径）
     *
     * @param string|null $path 相对路径，如 /upload/avatar/xxx.jpg
     * @param bool $secure 是否使用 HTTPS
     * @return string 完整 URL
     */
    public function asset(?string $path = null, bool $secure = false): string
    {
        if ($path === null || $path === '') {
            return $this->base();
        }

        // 如果已经是完整 URL，直接返回
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $baseUrl = $this->base();

        // 移除末尾斜杠
        $baseUrl = rtrim($baseUrl, '/');

        // 确保路径以斜杠开头
        $path = '/' . ltrim($path, '/');

        // 处理 HTTPS
        if ($secure) {
            $baseUrl = str_replace('http://', 'https://', $baseUrl);
        }

        return $baseUrl . $path;
    }

    /**
     * 静态方式调用 asset（兼容全局使用）
     *
     * @param string|null $path 相对路径
     * @param bool $secure 是否使用 HTTPS
     * @return string
     */
    public static function assetStatic(?string $path = null, bool $secure = false): string
    {
        if (self::$instance === null) {
            // 如果实例不存在，使用环境变量
            if ($path === null || $path === '') {
                return $_ENV['DEFAULT_URI'] ?? 'http://localhost';
            }
            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                return $path;
            }
            $baseUrl = rtrim($_ENV['DEFAULT_URI'] ?? 'http://localhost', '/');
            $path = '/' . ltrim($path, '/');
            if ($secure) {
                $baseUrl = str_replace('http://', 'https://', $baseUrl);
            }
            return $baseUrl . $path;
        }
        return self::$instance->asset($path, $secure);
    }

    /**
     * 获取安全 URL（https）
     *
     * @param string $route 路由名称
     * @param array $parameters 路由参数
     * @return string
     */
    public function secure(string $route, array $parameters = []): string
    {
        $url = $this->to($route, $parameters, UrlGeneratorInterface::ABSOLUTE_URL);
        return str_replace('http://', 'https://', $url);
    }

    /**
     * 检查当前是否为 HTTPS
     *
     * @return bool
     */
    public function isSecure(): bool
    {
        $request = $this->requestStack->getCurrentRequest();
        return $request?->isSecure() ?? false;
    }
}