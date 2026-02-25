<?php
namespace App\Controller;

use App\Entity\Achat;
use App\Entity\Commande;
use App\Entity\Produit;
use App\Repository\CommandeRepository;
use App\Repository\ProduitRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CommandeController extends AbstractController
{
    #[Route('/commande', name: 'app_commande_index')]
    public function index(CommandeRepository $repo): Response
    {
        return $this->render('commande/index.html.twig', [
            'commandes' => $repo->findBy([], ['date' => 'DESC'])
        ]);
    }

    #[Route('/commande/new', name: 'app_commande_new', methods: ['GET', 'POST'])]
    public function new(Request $request, ProduitRepository $pRepo, EntityManagerInterface $em): Response
    {
        $produits = $pRepo->findAll();

        if ($request->isMethod('POST')) {
            $pIds = $request->request->all('produit');
            $qtes = $request->request->all('qte');

            if (empty($pIds)) {
                $this->addFlash('danger', 'Une commande doit contenir au moins un produit.');
                return $this->redirectToRoute('app_commande_new');
            }

            $commande = new Commande();
            $totalCommande = 0;

            foreach ($pIds as $idx => $id) {
                $produit = $pRepo->find($id);
                $qte = (int)$qtes[$idx];

                if ($produit && $qte > 0) {
                    $achat = new Achat();
                    $achat->setProduit($produit)
                          ->setQteAchete($qte)
                          ->setPrixUnitaire($produit->getPrix());
                    
                    $totalCommande += ($produit->getPrix() * $qte);
                    $commande->addAchat($achat);
                }
            }

            $commande->setMontant((string)$totalCommande);
            $em->persist($commande);
            $em->flush();

            $this->addFlash('success', 'Commande #'.$commande->getId().' enregistrée !');
            return $this->redirectToRoute('app_commande_index');
        }

        return $this->render('commande/new.html.twig', ['produits' => $produits]);
    }
}