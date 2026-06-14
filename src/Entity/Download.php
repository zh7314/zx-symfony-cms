<?php

namespace App\Entity;

use App\Repository\DownloadRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DownloadRepository::class)]
#[ORM\Table(name: 'download', options: ['comment' => '文件下载表'])]
class Download
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(type: Types::BIGINT)]
    public ?int $id = null;

    #[ORM\Column(length: 100, nullable: true, options: ['comment' => '文件名称'])]
    public ?string $name = null;

    #[ORM\Column(type: Types::TEXT, nullable: true, options: ['comment' => '文件简介'])]
    public ?string $introduction = null;

    #[ORM\Column(length: 200, nullable: true, options: ['comment' => '连接地址'])]
    public ?string $url = null;

    #[ORM\Column(type: Types::SMALLINT, options: ['default' => 10, 'comment' => '上传到本地服务器10是，20是外部地址'])]
    public int $isLocal = 10;

    #[ORM\Column(type: Types::BIGINT, options: ['default' => 0, 'comment' => '管理员ID'])]
    public int $adminId = 0;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, options: ['default' => 'CURRENT_TIMESTAMP', 'comment' => '创建时间'])]
    public ?\DateTimeInterface $createAt = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, options: ['default' => 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP', 'comment' => '更新时间'])]
    public ?\DateTimeInterface $updateAt = null;

    #[ORM\Column(type: Types::SMALLINT, options: ['default' => 10, 'comment' => '是否显示10是20不显示'])]
    public int $isShow = 10;

    #[ORM\Column(type: Types::SMALLINT, nullable: true, options: ['default' => 255, 'comment' => '排序越小越往前'])]
    public ?int $sort = 255;

    #[ORM\Column(length: 200, nullable: true, options: ['comment' => '文件路径url'])]
    public ?string $path = null;

    #[ORM\Column(type: Types::BIGINT, options: ['default' => 0, 'comment' => '分类id'])]
    public int $downloadCateId = 0;

    #[ORM\Column(length: 200, nullable: true, options: ['comment' => '封面图url'])]
    public ?string $pic = null;

    #[ORM\Column(length: 10, options: ['default' => 'PC', 'comment' => '平台类型'])]
    public string $platform = 'PC';

    #[ORM\Column(length: 10, options: ['default' => 'zh-CN', 'comment' => '语言类型'])]
    public string $lang = 'zh-CN';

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

    public function getIntroduction(): ?string
    {
        return $this->introduction;
    }

    public function setIntroduction(?string $introduction): self
    {
        $this->introduction = $introduction;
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

    public function getIsLocal(): int
    {
        return $this->isLocal;
    }

    public function setIsLocal(int $isLocal): self
    {
        $this->isLocal = $isLocal;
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

    public function getIsShow(): int
    {
        return $this->isShow;
    }

    public function setIsShow(int $isShow): self
    {
        $this->isShow = $isShow;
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

    public function getPath(): ?string
    {
        return $this->path;
    }

    public function setPath(?string $path): self
    {
        $this->path = $path;
        return $this;
    }

    public function getDownloadCateId(): int
    {
        return $this->downloadCateId;
    }

    public function setDownloadCateId(int $downloadCateId): self
    {
        $this->downloadCateId = $downloadCateId;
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