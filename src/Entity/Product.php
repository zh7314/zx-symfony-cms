<?php

namespace App\Entity;

use App\Repository\ProductRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProductRepository::class)]
#[ORM\Table(name: 'product', options: ['comment' => '产品表'])]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(type: Types::BIGINT, options: ['comment' => '产品id'])]
    public ?int $id = null;

    #[ORM\Column(type: Types::INTEGER, options: ['default' => 0, 'comment' => '产品分类ID'])]
    public int $productCateId = 0;

    #[ORM\Column(length: 100, nullable: true, options: ['comment' => '产品标题'])]
    public ?string $title = null;

    #[ORM\Column(length: 100, nullable: true, options: ['comment' => '产品短标题'])]
    public ?string $shortTitle = null;

    #[ORM\Column(type: Types::TEXT, nullable: true, options: ['comment' => '产品内容'])]
    public ?string $content = null;

    #[ORM\Column(type: Types::INTEGER, options: ['default' => 0, 'comment' => '创建者ID'])]
    public int $adminId = 0;

    #[ORM\Column(type: Types::INTEGER, nullable: true, options: ['default' => 0, 'comment' => '浏览数'])]
    public ?int $viewCount = 0;

    #[ORM\Column(type: Types::SMALLINT, options: ['default' => 10, 'comment' => '10是默认显示，20是不显示'])]
    public int $isShow = 10;

    #[ORM\Column(type: Types::SMALLINT, options: ['default' => 255, 'comment' => '排序越小越往前'])]
    public int $sort = 255;

    #[ORM\Column(length: 200, nullable: true, options: ['comment' => '产品外部URL'])]
    public ?string $url = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true, options: ['comment' => '开始时间'])]
    public ?\DateTimeInterface $startTime = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true, options: ['comment' => '结束时间'])]
    public ?\DateTimeInterface $endTime = null;

    #[ORM\Column(length: 200, nullable: true, options: ['comment' => '产品首页大图文件'])]
    public ?string $pic = null;

    #[ORM\Column(type: Types::TEXT, nullable: true, options: ['comment' => '产品多图文件集合'])]
    public ?string $pics = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, options: ['default' => 'CURRENT_TIMESTAMP', 'comment' => '创建时间'])]
    public ?\DateTimeInterface $createAt = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, options: ['default' => 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP', 'comment' => '更新时间'])]
    public ?\DateTimeInterface $updateAt = null;

    #[ORM\Column(length: 200, nullable: true, options: ['comment' => '视频地址'])]
    public ?string $videoUrl = null;

    #[ORM\Column(length: 10, options: ['default' => 'PC', 'comment' => '平台类型'])]
    public string $platform = 'PC';

    #[ORM\Column(length: 10, options: ['default' => 'zh-CN', 'comment' => '语言类型'])]
    public string $lang = 'zh-CN';

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProductCateId(): int
    {
        return $this->productCateId;
    }

    public function setProductCateId(int $productCateId): self
    {
        $this->productCateId = $productCateId;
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

    public function getShortTitle(): ?string
    {
        return $this->shortTitle;
    }

    public function setShortTitle(?string $shortTitle): self
    {
        $this->shortTitle = $shortTitle;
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

    public function getAdminId(): int
    {
        return $this->adminId;
    }

    public function setAdminId(int $adminId): self
    {
        $this->adminId = $adminId;
        return $this;
    }

    public function getViewCount(): ?int
    {
        return $this->viewCount;
    }

    public function setViewCount(?int $viewCount): self
    {
        $this->viewCount = $viewCount;
        return $this;
    }

    public function getIsShow(): int
    {
        return $this->isShow;
    }

    public function setIsShow(int $isShow): self
    {
        $this->isShow = $isShow;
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

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(?string $url): self
    {
        $this->url = $url;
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

    public function getPic(): ?string
    {
        return $this->pic;
    }

    public function setPic(?string $pic): self
    {
        $this->pic = $pic;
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

    public function getVideoUrl(): ?string
    {
        return $this->videoUrl;
    }

    public function setVideoUrl(?string $videoUrl): self
    {
        $this->videoUrl = $videoUrl;
        return $this;
    }

    public function getPlatform(): string
    {
        return $this->platform;
    }

    public function setPlatform(string $platform): self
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