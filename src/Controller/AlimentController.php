<?php

namespace App\Controller;

use App\Entity\Aliment;
use App\Form\AlimentType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AlimentController extends AbstractController
{
    #[Route('/getionnaire/aliment/new', name: 'app_aliment')]
    public function index(EntityManagerInterface $em, Request $request): Response
    {
        $aliment = new Aliment();
        $form = $this->createForm(AlimentType::class, $aliment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Facteurs vers l'unité de base (ex. g pour masse, ml pour liquide)
            // Ajuste 'sac' selon le poids d'un sac chez toi (ex. 50000 pour 50 kg en g, ou 50 si ta base est le kg)
            $multiplicateurs = [
                'kg' => 1,
                'sac' => 50, // à adapter selon le format du sac (ex. 50 kg = 50000 g)
                'tonne' => 1000, // 1 tonne = 1 000 000 g
                'L' => 1, // 1 L = 1 000 ml
            ];

            $unite = (string) $aliment->getUniteMesure();
            $quantiteSaisie = (float) $aliment->getQuantiteStock();
            $facteur = $multiplicateurs[$unite] ?? 1;

            $aliment->setQuantiteStock($quantiteSaisie * $facteur);
            $aliment->setUser($this->getUser());

            $em->persist($aliment);
            $em->flush();

            return $this->redirectToRoute('app_aliment_list');
        }
        return $this->render('aliment/index.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/getionnaire/aliment/list', name: 'app_aliment_list')]
    public function list(EntityManagerInterface $em): Response
    {
        $aliments = $em->getRepository(Aliment::class)->findAll();

        return $this->render('aliment/list.html.twig', [
            'aliments' => $aliments,
        ]);
    }

    #[Route('/admin/aliment/{id}/edit', name: 'app_aliment_edit')]
    public function edit(EntityManagerInterface $em, int $id, Request $request): Response
    {
        $aliment = $em->getRepository(Aliment::class)->find($id);

        if (!$aliment) {
            return $this->redirectToRoute('app_aliment_list');
        }

        $form = $this->createForm(AlimentType::class, $aliment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $aliment->setUser($this->getUser());
            $em->persist($aliment);
            $em->flush();

            return $this->redirectToRoute('app_aliment_list');
        }

        return $this->render('aliment/index.html.twig', [
            'form' => $form->createView(),
            'aliment' => $aliment,
        ]);
    }

    #[Route('/admin/aliment/{id}/delete', name: 'app_aliment_delete')]
    public function delete(EntityManagerInterface $em, int $id): Response
    {
        $aliment = $em->getRepository(Aliment::class)->find($id);
        if (!$aliment) {
            return $this->redirectToRoute('app_aliment_list');
        }

        $em->remove($aliment);
        $em->flush();

        return $this->redirectToRoute('app_aliment_list');
    }
}

