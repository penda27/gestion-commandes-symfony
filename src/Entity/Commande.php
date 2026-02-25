<?php
namespace App\Entity;

use App\Repository\CommandeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CommandeRepository::class)]
class Commande {
    #[ORM\Id] 
    #[ORM\GeneratedValue] 
    #[ORM\Column] 
    private ?int $id = null;

    #[ORM\Column(type: 'datetime')] 
    private ?\DateTimeInterface $date = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)] 
    private ?string $montant = null;

    #[ORM\OneToMany(mappedBy: 'commande', targetEntity: Achat::class, cascade: ['persist', 'remove'], orphanRemoval: true)] 
    private Collection $achats;

    public function __construct() { 
        $this->achats = new ArrayCollection(); 
        $this->date = new \DateTime(); 
    }

    public function getId(): ?int { return $this->id; }
    
    public function getDate(): ?\DateTimeInterface { return $this->date; }
    public function setDate(\DateTimeInterface $date): self { $this->date = $date; return $this; }
    
    public function getMontant(): ?string { return $this->montant; }
    public function setMontant(string $montant): self { $this->montant = $montant; return $this; }
    
    public function getAchats(): Collection { return $this->achats; }

    public function addAchat(Achat $achat): self {
        if (!$this->achats->contains($achat)) { 
            $this->achats->add($achat); 
            $achat->setCommande($this); 
        }
        return $this;
    }

    public function removeAchat(Achat $achat): self {
        if ($this->achats->removeElement($achat)) {
            // set the owning side to null (unless already changed)
            if ($achat->getCommande() === $this) {
                $achat->setCommande(null);
            }
        }
        return $this;
    }
}