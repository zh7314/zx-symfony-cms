<?php

namespace App\Entity;

use App\Repository\AdminLogRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AdminLogRepository::class)]
#[ORM\Table(name: 'admin_log', options: ['comment' => '管理员日志表'])]
class AdminLog
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(type: Types::BIGINT, options: ['comment' => 'ID'])]
    public ?int $id = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true, options: ['default' => 'CURRENT_TIMESTAMP', 'comment' => '创建时间'])]
    public ?\DateTimeInterface $createAt = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true, options: ['default' => 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP', 'comment' => '更新时间'])]
    public ?\DateTimeInterface $updateAt = null;

    #[ORM\Column(length: 10, nullable: true, options: ['comment' => '请求方式'])]
    public ?string $method = null;

    #[ORM\Column(length: 500, nullable: true, options: ['comment' => '请求url带参数'])]
    public ?string $url = null;

    #[ORM\Column(length: 50, nullable: true, options: ['comment' => '框架里定义的路由名称'])]
    public ?string $routeName = null;

    #[ORM\Column(length: 500, nullable: true, options: ['comment' => '请求url不带参数'])]
    public ?string $path = null;

    #[ORM\Column(length: 15, nullable: true, options: ['comment' => '请求ip'])]
    public ?string $requestIp = null;

    #[ORM\Column(type: Types::TEXT, nullable: true, options: ['comment' => '请求参数'])]
    public ?string $data = null;

    #[ORM\Column(type: Types::BIGINT, options: ['default' => 0, 'comment' => '管理员ID'])]
    public int $adminId = 0;

    #[ORM\Column(length: 20, nullable: true, options: ['comment' => '管理员名称'])]
    public ?string $adminName = null;

    #[ORM\Column(length: 100, nullable: true, options: ['comment' => '路由描述'])]
    public ?string $routeDesc = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCreateAt(): ?\DateTimeInterface
    {
        return $this->createAt;
    }

    public function setCreateAt(?\DateTimeInterface $createAt): self
    {
        $this->createAt = $createAt;
        return $this;
    }

    public function getUpdateAt(): ?\DateTimeInterface
    {
        return $this->updateAt;
    }

    public function setUpdateAt(?\DateTimeInterface $updateAt): self
    {
        $this->updateAt = $updateAt;
        return $this;
    }

    public function getMethod(): ?string
    {
        return $this->method;
    }

    public function setMethod(?string $method): self
    {
        $this->method = $method;
        return $this;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(?string $url): self
    {
        $this->url = $url;
        return $this;
    }

    public function getRouteName(): ?string
    {
        return $this->routeName;
    }

    public function setRouteName(?string $routeName): self
    {
        $this->routeName = $routeName;
        return $this;
    }

    public function getPath(): ?string
    {
        return $this->path;
    }

    public function setPath(?string $path): self
    {
        $this->path = $path;
        return $this;
    }

    public function getRequestIp(): ?string
    {
        return $this->requestIp;
    }

    public function setRequestIp(?string $requestIp): self
    {
        $this->requestIp = $requestIp;
        return $this;
    }

    public function getData(): ?string
    {
        return $this->data;
    }

    public function setData(?string $data): self
    {
        $this->data = $data;
        return $this;
    }

    public function getAdminId(): int
    {
        return $this->adminId;
    }

    public function setAdminId(int $adminId): self
    {
        $this->adminId = $adminId;
        return $this;
    }

    public function getAdminName(): ?string
    {
        return $this->adminName;
    }

    public function setAdminName(?string $adminName): self
    {
        $this->adminName = $adminName;
        return $this;
    }

    public function getRouteDesc(): ?string
    {
        return $this->routeDesc;
    }

    public function setRouteDesc(?string $routeDesc): self
    {
        $this->routeDesc = $routeDesc;
        return $this;
    }
}