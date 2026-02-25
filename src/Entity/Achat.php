<?php
namespace App\Entity;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Achat {
    #[ORM\Id] #[ORM\GeneratedValue] #[ORM\Column] private ?int $id = null;
    #[ORM\ManyToOne] #[ORM\JoinColumn(nullable: false)] private ?Produit $produit = null;
    #[ORM\Column] private ?int $qteAchete = null;
    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)] private ?string $prixUnitaire = null;
    #[ORM\ManyToOne(inversedBy: 'achats')] #[ORM\JoinColumn(nullable: false)] private ?Commande $commande = null;

    public function getId(): ?int { return $this->id; }
    public function getProduit(): ?Produit { return $this->produit; }
    public function setProduit(?Produit $produit): self { $this->produit = $produit; return $this; }
    public function getQteAchete(): ?int { return $this->qteAchete; }
    public function setQteAchete(int $qteAchete): self { $this->qteAchete = $qteAchete; return $this; }
    public function getPrixUnitaire(): ?string { return $this->prixUnitaire; }
    public function setPrixUnitaire(string $prixUnitaire): self { $this->prixUnitaire = $prixUnitaire; return $this; }
    public function getCommande(): ?Commande { return $this->commande; }
    public function setCommande(?Commande $commande): self { $this->commande = $commande; return $this; }
}