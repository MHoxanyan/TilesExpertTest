<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
#[ORM\Table(name: "images")]
class Image
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: "integer")]
    public ?int $id = null;

    #[Assert\NotBlank]
    #[Assert\Url]
    #[ORM\Column(type: "string", length: 255)]
    public ?string $url = null;

    #[Assert\NotBlank]
    #[Assert\Positive]
    #[ORM\Column(type: "integer")]
    public ?int $min_width = null;

    #[Assert\NotBlank]
    #[Assert\Positive]
    #[ORM\Column(type: "integer")]
    public ?int $min_height = null;

    #[Assert\Length(max: 200)]
    #[ORM\Column(type: "string", length: 200)]
    public ?string $title = null;

    #[ORM\Column(type: "string", length: 255)]
    public ?string $path = null; // путь к обработанному изображению

    #[ORM\Column(type: "datetime_immutable")]
    public ?\DateTimeImmutable $created_at = null;

    public function __construct()
    {
        $this->created_at = new \DateTimeImmutable();
    }
}
