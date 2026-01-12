<?php

namespace App\Entity;

use App\Repository\JoueurPartieRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: JoueurPartieRepository::class)]
class JoueurPartie
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 20)]
    private ?string $role = null;

    #[ORM\ManyToOne(targetEntity: Joueur::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?Joueur $joueur = null;

    #[ORM\ManyToOne(targetEntity: Personnage::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Personnage $personnage = null;

    #[ORM\ManyToOne(targetEntity: Partie::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?Partie $partie = null;

    public function getId(): ?int { return $this->id; }
    public function getRole(): ?string { return $this->role; }
    public function setRole(string $role): static { $this->role = $role; return $this; }
    public function getJoueur(): ?Joueur { return $this->joueur; }
    public function setJoueur(Joueur $j): static { $this->joueur = $j; return $this; }
    public function getPersonnage(): ?Personnage { return $this->personnage; }
    public function setPersonnage(?Personnage $p): static { $this->personnage = $p; return $this; }
    public function getPartie(): ?Partie { return $this->partie; }
    public function setPartie(Partie $p): static { $this->partie = $p; return $this; }
}
