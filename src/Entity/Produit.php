<?php
namespace App\Entity;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Produit {
    #[ORM\Id] #[ORM\GeneratedValue] #[ORM\Column] private ?int $id = null;
    #[ORM\Column(length: 255)] private ?string $libelle = null;
    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)] private ?string $prix = null;
    #[ORM\Column] private ?int $qteStock = null;
    #[ORM\ManyToOne(inversedBy: 'produits')] #[ORM\JoinColumn(nullable: false)] private ?Categorie $categorie = null;

    public function getId(): ?int { return $this->id; }
    public function getLibelle(): ?string { return $this->libelle; }
    public function setLibelle(string $libelle): self { $this->libelle = $libelle; return $this; }
    public function getPrix(): ?string { return $this->prix; }
    public function setPrix(string $prix): self { $this->prix = $prix; return $this; }
    public function getQteStock(): ?int { return $this->qteStock; }
    public function setQteStock(int $qteStock): self { $this->qteStock = $qteStock; return $this; }
    public function getCategorie(): ?Categorie { return $this->categorie; }
    public function setCategorie(?Categorie $categorie): self { $this->categorie = $categorie; return $this; }
    public function __toString(): string { return $this->libelle . " (" . $this->prix . "€)"; }
}