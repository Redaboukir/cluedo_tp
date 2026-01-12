<?php

namespace App\Entity;

use App\Repository\PartieRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PartieRepository::class)]
class Partie
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: "datetime")]
    private ?\DateTimeInterface $date_partie = null;

    public function getId(): ?int { return $this->id; }
    public function getDatePartie(): ?\DateTimeInterface { return $this->date_partie; }
    public function setDatePartie(\DateTimeInterface $date): static { $this->date_partie = $date; return $this; }
}
