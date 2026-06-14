<?php

namespace App\Entity;

use App\Repository\AdminPermissionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AdminPermissionRepository::class)]
#[ORM\Table(name: 'admin_permission', options: ['comment' => '管理员权限表'])]
class AdminPermission
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(type: Types::BIGINT, options: ['comment' => 'ID'])]
    public ?int $id = null;

    #[ORM\Column(type: Types::BIGINT, options: ['default' => 0, 'comment' => '父ID 0是顶级'])]
    public int $parentId = 0;

    #[ORM\Column(length: 50, nullable: true, options: ['comment' => '控制名称'])]
    public ?string $name = null;

    #[ORM\Column(length: 100, nullable: true, options: ['comment' => '控制器URL'])]
    public ?string $path = null;

    #[ORM\Column(length: 100, nullable: true, options: ['comment' => 'vue前台页面'])]
    public ?string $component = null;

    #[ORM\Column(type: Types::SMALLINT, options: ['default' => 10, 'comment' => '作为菜单显示,10是,20不是'])]
    public int $isMenu = 10;

    #[ORM\Column(length: 50, nullable: true, options: ['comment' => '小图标名称'])]
    public ?string $icon = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, options: ['default' => 'CURRENT_TIMESTAMP', 'comment' => '创建时间'])]
    public ?\DateTimeInterface $createAt = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, options: ['default' => 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP', 'comment' => '更新时间'])]
    public ?\DateTimeInterface $updateAt = null;

    #[ORM\Column(type: Types::SMALLINT, nullable: true, options: ['default' => 255, 'comment' => '排序越小越往前'])]
    public ?int $sort = 255;

    #[ORM\Column(type: Types::SMALLINT, options: ['default' => 10, 'comment' => '10显示20不显示'])]
    public int $hidden = 10;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getParentId(): int
    {
        return $this->parentId;
    }

    public function setParentId(int $parentId): self
    {
        $this->parentId = $parentId;
        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): self
    {
        $this->name = $name;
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

    public function getComponent(): ?string
    {
        return $this->component;
    }

    public function setComponent(?string $component): self
    {
        $this->component = $component;
        return $this;
    }

    public function getIsMenu(): int
    {
        return $this->isMenu;
    }

    public function setIsMenu(int $isMenu): self
    {
        $this->isMenu = $isMenu;
        return $this;
    }

    public function getIcon(): ?string
    {
        return $this->icon;
    }

    public function setIcon(?string $icon): self
    {
        $this->icon = $icon;
        return $this;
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

    public function getSort(): ?int
    {
        return $this->sort;
    }

    public function setSort(?int $sort): self
    {
        $this->sort = $sort;
        return $this;
    }

    public function getHidden(): int
    {
        return $this->hidden;
    }

    public function setHidden(int $hidden): self
    {
        $this->hidden = $hidden;
        return $this;
    }
}