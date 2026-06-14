<?php

namespace App\Entity;

use App\Repository\AdminGroupRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AdminGroupRepository::class)]
#[ORM\Table(name: 'admin_group', options: ['comment' => 'admin权限组'])]
class AdminGroup
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(type: Types::BIGINT, options: ['comment' => 'ID'])]
    public ?int $id = null;

    #[ORM\Column(type: Types::BIGINT, options: ['default' => 0, 'comment' => '父ID 0是顶级'])]
    public int $parentId = 0;

    #[ORM\Column(length: 50, nullable: true, options: ['comment' => '分组名称'])]
    public ?string $name = null;

    #[ORM\Column(type: Types::TEXT, nullable: true, options: ['comment' => 'permission_id集合'])]
    public ?string $permissionIds = null;

    #[ORM\Column(type: Types::SMALLINT, options: ['default' => 255, 'comment' => '排序越小越往前'])]
    public int $sort = 255;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, options: ['default' => 'CURRENT_TIMESTAMP', 'comment' => '创建时间'])]
    public ?\DateTimeInterface $createAt = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, options: ['default' => 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP', 'comment' => '更新时间'])]
    public ?\DateTimeInterface $updateAt = null;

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

    public function getPermissionIds(): ?string
    {
        return $this->permissionIds;
    }

    public function setPermissionIds(?string $permissionIds): self
    {
        $this->permissionIds = $permissionIds;
        return $this;
    }

    public function getSort(): int
    {
        return $this->sort;
    }

    public function setSort(int $sort): self
    {
        $this->sort = $sort;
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
}