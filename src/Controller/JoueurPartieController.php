<?php

namespace App\Controller;

use App\Entity\JoueurPartie;
use App\Form\JoueurPartieType;
use App\Repository\JoueurPartieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/joueur/partie')]
final class JoueurPartieController extends AbstractController
{
    #[Route(name: 'app_joueur_partie_index', methods: ['GET'])]
    public function index(JoueurPartieRepository $joueurPartieRepository): Response
    {
        return $this->render('joueur_partie/index.html.twig', [
            'joueur_parties' => $joueurPartieRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_joueur_partie_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $joueurPartie = new JoueurPartie();
        $form = $this->createForm(JoueurPartieType::class, $joueurPartie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($joueurPartie);
            $entityManager->flush();

            return $this->redirectToRoute('app_joueur_partie_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('joueur_partie/new.html.twig', [
            'joueur_partie' => $joueurPartie,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_joueur_partie_show', methods: ['GET'])]
    public function show(JoueurPartie $joueurPartie): Response
    {
        return $this->render('joueur_partie/show.html.twig', [
            'joueur_partie' => $joueurPartie,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_joueur_partie_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, JoueurPartie $joueurPartie, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(JoueurPartieType::class, $joueurPartie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_joueur_partie_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('joueur_partie/edit.html.twig', [
            'joueur_partie' => $joueurPartie,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_joueur_partie_delete', methods: ['POST'])]
    public function delete(Request $request, JoueurPartie $joueurPartie, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$joueurPartie->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($joueurPartie);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_joueur_partie_index', [], Response::HTTP_SEE_OTHER);
    }
}
