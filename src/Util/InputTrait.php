<?php

namespace App\Util;

use Symfony\Component\HttpFoundation\Request;
use Exception;

trait InputTrait
{
    /**
     * 仿Laravel input方法
     * @param Request $request 请求对象
     * @param string $key 参数名
     * @param mixed $default 默认值
     * @param string $type 类型 int/float/string/array/bool
     * @return mixed
     * @throws Exception
     */
    protected function input(Request $request, string $key, mixed $default = null, string $type = 'string'): mixed
    {
        $rawValue = null;

        // 优先级：POST表单 > JSON Body > GET > 路由参数
        if ($request->request->has($key)) {
            $rawValue = $request->request->get($key);
        } elseif ($request->getPayload()->has($key)) {
            $rawValue = $request->getPayload()->get($key);
        } elseif ($request->query->has($key)) {
            $rawValue = $request->query->get($key);
        } elseif ($request->attributes->has($key)) {
            $rawValue = $request->attributes->get($key);
        }

        // 调用你的类型校验过滤方法
        return parameterCheck($rawValue, $type, $default);
    }

    /**
     * 获取所有合并参数（POST+JSON+GET+路由）
     */
    protected function inputAll(Request $request): array
    {
        return array_merge(
            $request->attributes->all(),
            $request->query->all(),
            $request->request->all(),
            $request->getPayload()->all()
        );
    }
}
