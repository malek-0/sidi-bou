<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
class Menu
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    #[Assert\Image(
        mimeTypes: ["image/jpeg", "image/png", "image/webp"],
        mimeTypesMessage: "Please upload a valid image (JPEG, PNG, WEBP)."
    )]
    private ?string $picture = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nomArticle = null;

    #[ORM\Column(length: 255)]
    private ?string $prixArticle = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPicture(): ?string
    {
        return $this->picture;
    }

    public function setPicture(?string $picture): self
    {
        $this->picture = $picture;

        return $this;
    }

    public function getNomArticle(): ?string
    {
        return $this->nomArticle;
    }

    public function setNomArticle(?string $nomArticle): static
    {
        $this->nomArticle = $nomArticle;

        return $this;
    }

    public function getPrixArticle(): ?string
    {
        return $this->prixArticle;
    }

    public function setPrixArticle(string $prixArticle): static
    {
        $this->prixArticle = $prixArticle;

        return $this;
    }
}
