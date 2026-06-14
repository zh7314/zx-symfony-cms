<?php

namespace App\Entity;

use App\Repository\BannerRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BannerRepository::class)]
#[ORM\Table(name: 'banner', options: ['comment' => 'banner表'])]
class Banner
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(type: Types::BIGINT, options: ['comment' => 'bannerID'])]
    public ?int $id = null;

    #[ORM\Column(type: Types::BIGINT, options: ['default' => 0, 'comment' => '分类id'])]
    public int $bannerCateId = 0;

    #[ORM\Column(length: 200, options: ['comment' => 'banner名称'])]
    public ?string $name = null;

    #[ORM\Column(type: Types::BIGINT, nullable: true, options: ['comment' => '创建ID'])]
    public ?int $adminId = null;

    #[ORM\Column(length: 200, options: ['comment' => '跳转链接'])]
    public ?string $url = null;

    #[ORM\Column(type: Types::SMALLINT, options: ['default' => 255, 'comment' => '排序越小越往前'])]
    public int $sort = 255;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true, options: ['comment' => '开始时间'])]
    public ?\DateTimeInterface $startTime = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true, options: ['comment' => '结束时间'])]
    public ?\DateTimeInterface $endTime = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, options: ['default' => 'CURRENT_TIMESTAMP', 'comment' => '创建时间'])]
    public ?\DateTimeInterface $createAt = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, options: ['default' => 'CURRENT_TIMESTAMP', 'comment' => '更新时间'])]
    public ?\DateTimeInterface $updateAt = null;

    #[ORM\Column(length: 200, nullable: true, options: ['comment' => '图片地址'])]
    public ?string $picPath = null;

    #[ORM\Column(length: 200, nullable: true, options: ['comment' => '视频地址'])]
    public ?string $videoPath = null;

    #[ORM\Column(length: 10, nullable: true, options: ['default' => 'PC', 'comment' => '平台类型'])]
    public ?string $platform = 'PC';

    #[ORM\Column(length: 10, nullable: true, options: ['default' => 'zh-CN', 'comment' => '语言类型默认'])]
    public ?string $lang = 'zh-CN';

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getBannerCateId(): int
    {
        return $this->bannerCateId;
    }

    public function setBannerCateId(int $bannerCateId): self
    {
        $this->bannerCateId = $bannerCateId;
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

    public function getAdminId(): ?int
    {
        return $this->adminId;
    }

    public function setAdminId(?int $adminId): self
    {
        $this->adminId = $adminId;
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

    public function getSort(): int
    {
        return $this->sort;
    }

    public function setSort(int $sort): self
    {
        $this->sort = $sort;
        return $this;
    }

    public function getStartTime(): ?\DateTimeInterface
    {
        return $this->startTime;
    }

    public function setStartTime(?\DateTimeInterface $startTime): self
    {
        $this->startTime = $startTime;
        return $this;
    }

    public function getEndTime(): ?\DateTimeInterface
    {
        return $this->endTime;
    }

    public function setEndTime(?\DateTimeInterface $endTime): self
    {
        $this->endTime = $endTime;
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

    public function getPicPath(): ?string
    {
        return $this->picPath;
    }

    public function setPicPath(?string $picPath): self
    {
        $this->picPath = $picPath;
        return $this;
    }

    public function getVideoPath(): ?string
    {
        return $this->videoPath;
    }

    public function setVideoPath(?string $videoPath): self
    {
        $this->videoPath = $videoPath;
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

    public function getLang(): ?string
    {
        return $this->lang;
    }

    public function setLang(?string $lang): self
    {
        $this->lang = $lang;
        return $this;
    }
}