<?php

namespace App\Entity;

use App\Repository\DeplacementRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DeplacementRepository::class)]
class Deplacement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Personnage::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?Personnage $personnage = null;

    #[ORM\ManyToOne(targetEntity: Piece::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?Piece $piece = null;

    #[ORM\Column(type: "date")]
    private ?\DateTimeInterface $date = null;

    #[ORM\Column(type: "time")]
    private ?\DateTimeInterface $heure_arrivee = null;

    #[ORM\Column(type: "time")]
    private ?\DateTimeInterface $heure_depart = null;

    public function getId(): ?int { return $this->id; }
    public function getPersonnage(): ?Personnage { return $this->personnage; }
    public function setPersonnage(Personnage $p): static { $this->personnage = $p; return $this; }
    public function getPiece(): ?Piece { return $this->piece; }
    public function setPiece(Piece $p): static { $this->piece = $p; return $this; }
    public function getDate(): ?\DateTimeInterface { return $this->date; }
    public function setDate(\DateTimeInterface $d): static { $this->date = $d; return $this; }
    public function getHeureArrivee(): ?\DateTimeInterface { return $this->heure_arrivee; }
    public function setHeureArrivee(\DateTimeInterface $h): static { $this->heure_arrivee = $h; return $this; }
    public function getHeureDepart(): ?\DateTimeInterface { return $this->heure_depart; }
    public function setHeureDepart(\DateTimeInterface $h): static { $this->heure_depart = $h; return $this; }
}
