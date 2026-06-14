<?php

namespace App\Entity;

use App\Repository\FileRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FileRepository::class)]
#[ORM\Table(name: 'file')]
class File
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    #[ORM\Column(type: Types::BIGINT, options: ['comment' => '文件ID'])]
    public ?int $id = null;

    #[ORM\Column(length: 50, nullable: true, options: ['comment' => '文件名称'])]
    public ?string $fileName = null;

    #[ORM\Column(length: 100, options: ['comment' => '文件路径'])]
    public ?string $filePath = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true, options: ['default' => 0, 'comment' => '文件大小'])]
    public ?int $fileSize = 0;

    #[ORM\Column(type: Types::BIGINT, nullable: true, options: ['default' => 0, 'comment' => '创建者ID'])]
    public ?int $adminId = 0;

    #[ORM\Column(type: Types::INTEGER, nullable: true, options: ['default' => 0, 'comment' => '创建时间'])]
    public ?int $createAt = 0;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFileName(): ?string
    {
        return $this->fileName;
    }

    public function setFileName(?string $fileName): self
    {
        $this->fileName = $fileName;
        return $this;
    }

    public function getFilePath(): ?string
    {
        return $this->filePath;
    }

    public function setFilePath(?string $filePath): self
    {
        $this->filePath = $filePath;
        return $this;
    }

    public function getFileSize(): ?int
    {
        return $this->fileSize;
    }

    public function setFileSize(?int $fileSize): self
    {
        $this->fileSize = $fileSize;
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

    public function getCreateAt(): ?int
    {
        return $this->createAt;
    }

    public function setCreateAt(?int $createAt): self
    {
        $this->createAt = $createAt;
        return $this;
    }
}