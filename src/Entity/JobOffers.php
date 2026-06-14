<?php

namespace App\Entity;

use App\Repository\JobOffersRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: JobOffersRepository::class)]
#[ORM\Table(name: 'job_offers', options: ['comment' => '工作表'])]
class JobOffers
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(type: Types::BIGINT)]
    public ?int $id = null;

    #[ORM\Column(length: 100, options: ['comment' => '招聘工种'])]
    public ?string $title = null;

    #[ORM\Column(length: 200, nullable: true, options: ['comment' => '招聘链接URL'])]
    public ?string $url = null;

    #[ORM\Column(type: Types::TEXT, nullable: true, options: ['comment' => '招聘内容'])]
    public ?string $content = null;

    #[ORM\Column(type: Types::SMALLINT, options: ['default' => 10, 'comment' => '10是显示，20是不显示'])]
    public int $isShow = 10;

    #[ORM\Column(type: Types::SMALLINT, options: ['default' => 255, 'comment' => '排序'])]
    public int $sort = 255;

    #[ORM\Column(length: 100, nullable: true, options: ['comment' => '薪资范围'])]
    public ?string $salaryRange = null;

    #[ORM\Column(length: 50, nullable: true, options: ['comment' => '工作地点'])]
    public ?string $place = null;

    #[ORM\Column(length: 50, nullable: true, options: ['comment' => '招聘人数'])]
    public ?string $number = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, options: ['default' => 'CURRENT_TIMESTAMP', 'comment' => '创建时间'])]
    public ?\DateTimeInterface $createAt = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, options: ['default' => 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP', 'comment' => '更新时间'])]
    public ?\DateTimeInterface $updateAt = null;

    #[ORM\Column(length: 10, options: ['default' => 'PC', 'comment' => '平台类型'])]
    public string $platform = 'PC';

    #[ORM\Column(length: 10, options: ['default' => 'zh-CN', 'comment' => '语言类型'])]
    public string $lang = 'zh-CN';

    public function getId(): ?int
    {
        return $this->id;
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

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(?string $url): self
    {
        $this->url = $url;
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

    public function getSalaryRange(): ?string
    {
        return $this->salaryRange;
    }

    public function setSalaryRange(?string $salaryRange): self
    {
        $this->salaryRange = $salaryRange;
        return $this;
    }

    public function getPlace(): ?string
    {
        return $this->place;
    }

    public function setPlace(?string $place): self
    {
        $this->place = $place;
        return $this;
    }

    public function getNumber(): ?string
    {
        return $this->number;
    }

    public function setNumber(?string $number): self
    {
        $this->number = $number;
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