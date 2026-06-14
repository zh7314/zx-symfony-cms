<?php

namespace App\Entity;

use App\Repository\MessageRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MessageRepository::class)]
#[ORM\Table(name: 'message', options: ['comment' => '客户留言板表'])]
class Message
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(type: Types::BIGINT)]
    public ?int $id = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true, options: ['default' => 'CURRENT_TIMESTAMP', 'comment' => '创建时间'])]
    public ?\DateTimeInterface $createAt = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true, options: ['default' => 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP', 'comment' => '更新时间'])]
    public ?\DateTimeInterface $updateAt = null;

    #[ORM\Column(type: Types::SMALLINT, nullable: true, options: ['default' => 10, 'comment' => '10免费找货，20集中采购，30委托寄售'])]
    public ?int $type = 10;

    #[ORM\Column(length: 60, nullable: true, options: ['comment' => '手机'])]
    public ?string $mobile = null;

    #[ORM\Column(length: 60, nullable: true, options: ['comment' => '联系人名称'])]
    public ?string $realName = null;

    #[ORM\Column(length: 64, nullable: true, options: ['comment' => '电子邮箱'])]
    public ?string $email = null;

    #[ORM\Column(length: 60, nullable: true, options: ['comment' => 'ip'])]
    public ?string $ip = null;

    #[ORM\Column(type: Types::SMALLINT, nullable: true, options: ['default' => 10, 'comment' => '10未处理20已处理'])]
    public ?int $status = 10;

    #[ORM\Column(length: 80, nullable: true, options: ['comment' => '标题'])]
    public ?string $title = null;

    #[ORM\Column(type: Types::TEXT, nullable: true, options: ['comment' => '内容'])]
    public ?string $content = null;

    #[ORM\Column(type: Types::TEXT, nullable: true, options: ['comment' => '上传图片路径'])]
    public ?string $pics = null;

    #[ORM\Column(type: Types::SMALLINT, options: ['default' => 10, 'comment' => '10默认100成功'])]
    public int $isSent = 10;

    #[ORM\Column(length: 200, nullable: true, options: ['comment' => '处理备注'])]
    public ?string $remark = null;

    #[ORM\Column(length: 10, nullable: true, options: ['default' => 'PC', 'comment' => '平台类型'])]
    public ?string $platform = 'PC';

    #[ORM\Column(length: 10, options: ['default' => 'zh-CN', 'comment' => '语言类型'])]
    public string $lang = 'zh-CN';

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

    public function getType(): ?int
    {
        return $this->type;
    }

    public function setType(?int $type): self
    {
        $this->type = $type;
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

    public function getRealName(): ?string
    {
        return $this->realName;
    }

    public function setRealName(?string $realName): self
    {
        $this->realName = $realName;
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

    public function getIp(): ?string
    {
        return $this->ip;
    }

    public function setIp(?string $ip): self
    {
        $this->ip = $ip;
        return $this;
    }

    public function getStatus(): ?int
    {
        return $this->status;
    }

    public function setStatus(?int $status): self
    {
        $this->status = $status;
        return $this;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): self
    {
        $this->title = $title;
        return $this;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(?string $content): self
    {
        $this->content = $content;
        return $this;
    }

    public function getPics(): ?string
    {
        return $this->pics;
    }

    public function setPics(?string $pics): self
    {
        $this->pics = $pics;
        return $this;
    }

    public function getIsSent(): int
    {
        return $this->isSent;
    }

    public function setIsSent(int $isSent): self
    {
        $this->isSent = $isSent;
        return $this;
    }

    public function getRemark(): ?string
    {
        return $this->remark;
    }

    public function setRemark(?string $remark): self
    {
        $this->remark = $remark;
        return $this;
    }

    public function getPlatform(): ?string
    {
        return $this->platform;
    }

    public function setPlatform(?string $platform): self
    {
        $this->platform = $platform;
        return $this;
    }

    public function getLang(): string
    {
        return $this->lang;
    }

    public function setLang(string $lang): self
    {
        $this->lang = $lang;
        return $this;
    }
}