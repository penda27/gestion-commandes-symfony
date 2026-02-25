<?php
namespace App\DataFixtures;

use App\Entity\Categorie;
use App\Entity\Produit;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // On crée les 4 catégories de ton script
        $categories = [];
        foreach (['Informatique', 'Mobilier', 'Papeterie', 'Electronique'] as $libelle) {
            $cat = new Categorie();
            $cat->setLibelle($libelle);
            $manager->persist($cat);
            $categories[$libelle] = $cat;
        }

        // On ajoute tes produits
        $p1 = new Produit();
        $p1->setLibelle('Ordinateur portable')->setPrix('899.99')->setQteStock(10)->setCategorie($categories['Informatique']);
        
        $p2 = new Produit();
        $p2->setLibelle('Souris sans fil')->setPrix('25.50')->setQteStock(50)->setCategorie($categories['Informatique']);

        $p3 = new Produit();
        $p3->setLibelle('Clavier mécanique')->setPrix('79.99')->setQteStock(30)->setCategorie($categories['Informatique']);

        $manager->persist($p1);
        $manager->persist($p2);
        $manager->persist($p3);

        $manager->flush();
    }
}