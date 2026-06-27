<?php

namespace App\Entity;


use App\Repository\AdminRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AdminRepository::class)]
#[ORM\Table(name: 'admin', options: ['comment' => '管理员表'])]
#[ORM\HasLifecycleCallbacks]
class Admin
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(type: Types::BIGINT, options: ['comment' => '用户ID'])]
    public ?int $id = null;

    #[ORM\Column(length: 50, nullable: true, options: ['comment' => '系统管理用户名'])]
    public ?string $name = null;

    #[ORM\Column(length: 32, nullable: true, options: ['comment' => '密码'])]
    public ?string $password = null;

    #[ORM\Column(length: 4, nullable: true, options: ['comment' => '加密盐'])]
    public ?string $salt = null;

    #[ORM\Column(type: Types::SMALLINT, options: ['default' => 10, 'comment' => '10保密20男30女'])]
    public int $sex = 10;

    #[ORM\Column(length: 50, nullable: true, options: ['comment' => '邮件'])]
    public ?string $email = null;

    #[ORM\Column(length: 11, nullable: true, options: ['comment' => '手机号码'])]
    public ?string $mobile = null;

    #[ORM\Column(length: 15, nullable: true, options: ['comment' => '登陆IP'])]
    public ?string $loginIp = null;

    #[ORM\Column(type: Types::SMALLINT, options: ['default' => 10, 'comment' => '用户状态10是默认正常 20是禁止登陆'])]
    public int $status = 10;

    #[ORM\Column(length: 100, nullable: true, options: ['comment' => '用户头像'])]
    public ?string $avatar = null;

    #[ORM\Column(length: 20, nullable: true, options: ['comment' => '真是姓名'])]
    public ?string $realName = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true, options: ['comment' => '登陆token时间'])]
    public ?\DateTimeInterface $tokenTime = null;

    #[ORM\Column(type: Types::TEXT, nullable: true, options: ['comment' => '用户权限组ID集合'])]
    public ?string $adminGroupIds = null;

    #[ORM\Column(type: Types::SMALLINT, options: ['default' => 99, 'comment' => '是否管理员 10是，99不是'])]
    public int $isAdmin = 99;

    #[ORM\Column(type: Types::SMALLINT, options: ['default' => 255, 'comment' => '排序越小越往前'])]
    public int $sort = 255;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, options: ['default' => 'CURRENT_TIMESTAMP', 'comment' => '创建时间'])]
    public ?\DateTimeInterface $createAt = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, options: ['default' => 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP', 'comment' => '更新时间'])]
    public ?\DateTimeInterface $updateAt = null;

    #[ORM\Column(length: 32, nullable: true, options: ['comment' => 'token'])]
    public ?string $token = null;

    // Getter & Setter
    public function getId(): ?int
    {
        return $this->id;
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

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(?string $password): self
    {
        $this->password = $password;
        return $this;
    }

    public function getSalt(): ?string
    {
        return $this->salt;
    }

    public function setSalt(?string $salt): self
    {
        $this->salt = $salt;
        return $this;
    }

    public function getSex(): int
    {
        return $this->sex;
    }

    public function setSex(int $sex): self
    {
        $this->sex = $sex;
        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function getMobile(): ?string
    {
        return $this->mobile;
    }

    public function setMobile(?string $mobile): self
    {
        $this->mobile = $mobile;
        return $this;
    }

    public function getLoginIp(): ?string
    {
        return $this->loginIp;
    }

    public function setLoginIp(?string $loginIp): self
    {
        $this->loginIp = $loginIp;
        return $this;
    }

    public function getStatus(): int
    {
        return $this->status;
    }

    public function setStatus(int $status): self
    {
        $this->status = $status;
        return $this;
    }

    public function getAvatar(): ?string
    {
        return $this->avatar;
    }

    public function setAvatar(?string $avatar): self
    {
        $this->avatar = $avatar;
        return $this;
    }

    public function getRealName(): ?string
    {
        return $this->realName;
    }

    public function setRealName(?string $realName): self
    {
        $this->realName = $realName;
        return $this;
    }

    public function getTokenTime(): ?\DateTimeInterface
    {
        return $this->tokenTime;
    }

    public function setTokenTime(?\DateTimeInterface $tokenTime): self
    {
        $this->tokenTime = $tokenTime;
        return $this;
    }

    public function getAdminGroupIds(): ?string
    {
        return $this->adminGroupIds;
    }

    public function setAdminGroupIds(?string $adminGroupIds): self
    {
        $this->adminGroupIds = $adminGroupIds;
        return $this;
    }

    public function getIsAdmin(): int
    {
        return $this->isAdmin;
    }

    public function setIsAdmin(int $isAdmin): self
    {
        $this->isAdmin = $isAdmin;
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

    public function getToken(): ?string
    {
        return $this->token;
    }

    public function setToken(?string $token): self
    {
        $this->token = $token;
        return $this;
    }

//    public function jsonSerialize(): array
//    {
//        return [
//            'id' => $this->id,
//            'name' => $this->name,
//            'password' => $this->password,
//            'salt' => $this->salt,
//            'sex' => $this->sex,
//            'email' => $this->email,
//            'mobile' => $this->mobile,
//            'loginIp' => $this->loginIp,
//            'status' => $this->status,
//            'avatar' => $this->avatar,
//            'realName' => $this->realName,
//            'tokenTime' => $this->tokenTime?->format('Y-m-d H:i:s'),
//            'adminGroupIds' => $this->adminGroupIds,
//            'isAdmin' => $this->isAdmin,
//            'sort' => $this->sort,
//            'createAt' => $this->createAt?->format('Y-m-d H:i:s'),
//            'updateAt' => $this->updateAt?->format('Y-m-d H:i:s'),
//            'token' => $this->token,
//        ];
//    }

    // ==================== Lifecycle Callbacks 自动维护时间戳 ====================

    /**
     * 创建时自动设置时间
     */
    #[ORM\PrePersist]
    public function onPrePersist(): void
    {
        $this->createAt = new \DateTime();
        $this->updateAt = new \DateTime();
    }

    /**
     * 更新时自动设置时间
     */
    #[ORM\PreUpdate]
    public function onPreUpdate(): void
    {
        $this->updateAt = new \DateTime();
    }
}
