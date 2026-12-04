<?php 

// src/Controller/ApprovisionnementController.php
namespace App\Controller;

use App\DTO\ApprovisionnementDTO;
use App\Entity\Achat;
use App\Entity\Entree;
use App\Entity\Fournisseur;
use App\Entity\Lot;
use App\Entity\Medicament;
use App\Form\ApprovisionnementType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ApprovisionnementController extends AbstractController
{
    #[Route('/approvisionnement/nouveau', name: 'app_approvisionnement_nouveau')]
    public function nouveau(Request $request, EntityManagerInterface $em): Response
    {
        $dto = new ApprovisionnementDTO();

        $dto->numeroLot = sprintf(
            'LOT-%s-%04d',
            (new \DateTimeImmutable())->format('Ymd'),
            random_int(0, 9999)
        );
        $form = $this->createForm(ApprovisionnementType::class, $dto);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Coefficient de conversion vers l'unité de base (g, ml, ou unité de comptage)
            // Modifie les valeurs > 1 si un conditionnement a une contenance fixe chez toi (ex: 'sac' => 25000)
            $coefficients = [
                'kg' => 1000,
                'kilogramme' => 1000,
                'kilogrammes' => 1000,
                'g' => 1,
                'gramme' => 1,
                'grammes' => 1,
                'litre' => 1000,
                'l' => 1000,
                'litres' => 1000,
                'ml' => 1,
                'millilitre' => 1,
                'millilitres' => 1,
                'sac' => 1,
                'bidon' => 1,
                'flacon' => 1,
                'ampoule' => 1,
                'boîte' => 1,
                'boite' => 1,
                'sachet' => 1,
                'seringue' => 1,
                'dose' => 1,
                'unité' => 1,
                'unite' => 1,
            ];

            $uniteKey = mb_strtolower(trim((string) ($dto->forme ?? '')));
            $quantiteSaisie = (float) $dto->quantite;
            $coefficient = $coefficients[$uniteKey] ?? 1;
            
            $quantiteFinale = $quantiteSaisie * $coefficient;
            #
            // 1. Gestion du Fournisseur (existant ou nouveau)
            $fournisseur = $dto->fournisseur;
            if (!$fournisseur && $dto->nouveauFournisseurNom) {
                $fournisseur = new Fournisseur();
                $fournisseur->setNomSociete($dto->nouveauFournisseurNom);
                $fournisseur->setUser($this->getUser());
                $em->persist($fournisseur);
            }

            // 2. Gestion du Médicament (existant ou nouveau)
            $medicament = $dto->medicament;
            if (!$medicament && $dto->nouveauMedicamentNom) {
                $medicament = new Medicament();
                $medicament->setNomCommercial($dto->nouveauMedicamentNom);
                $medicament->setForme($dto->forme);
                $medicament->setPrixUnitaire($dto->prixUnitaire);
                $medicament->setUser($this->getUser());
                $em->persist($medicament);
            }

            // 3. Création du Lot
            $lot = new Lot();
            $lot->setMedicament($medicament);
            $lot->setDateExpiration($dto->dateExpiration);
            $lot->setQuantiteEnStock($quantiteFinale);
            $lot->setPrixAchatUnitaire($dto->prixAchatUnitaire);
            $em->persist($lot);

            // 4. Enregistrement de l'Entrée en stock
            $entree = new Entree();
            $entree->setFournisseur($fournisseur);
            $entree->setLot($lot);
            $entree->setQuantiteRecue($quantiteFinale);
            $entree->setDateEntree(new \DateTime());
            $entree->setUser($this->getUser());
            $em->persist($entree);

            // 5. Création de l'achat
            $achat = new Achat();
            $achat->setCreatetAt(new \DateTime());
            $achat->setMontant($dto->prixAchatUnitaire * $quantiteSaisie);
            $achat->setPrix($dto->prixAchatUnitaire);
            $achat->setQuantite($quantiteSaisie);
            $achat->setUser($this->getUser());
            $em->persist($achat);

            // Transaction globale en BDD
            $em->flush();

            $this->addFlash('success', 'L\'approvisionnement et le lot ont été enregistrés avec succès !');

            return $this->redirectToRoute('app_approvisionnement_nouveau');
        }

        return $this->render('approvisionnement/nouveau.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/approvisionnement/list', name: 'app_approvisionnement_list', methods: ['GET'])]
    public function index(EntityManagerInterface $em): Response
    {
        // On récupère toutes les entrées triées par date récente
        $entrees = $em->getRepository(Entree::class)->findBy([], ['dateEntree' => 'DESC']);
        return $this->render('approvisionnement/list.html.twig', [
            'entrees' => $entrees,
        ]);
    }

    #[Route('/approvisionnement/{id}/detail', name: 'app_approvisionnement_show', methods: ['GET'])]
    public function show(Entree $entree): Response
    {
        return $this->render('approvisionnement/show.html.twig', [
            'entree' => $entree,
        ]);
    }
}