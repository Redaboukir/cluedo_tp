<?php

namespace App\Controller;

use App\Entity\Deplacement;
use App\Form\DeplacementType;
use App\Repository\DeplacementRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/deplacement')]
final class DeplacementController extends AbstractController
{
    #[Route(name: 'app_deplacement_index', methods: ['GET'])]
    public function index(DeplacementRepository $deplacementRepository): Response
    {
        return $this->render('deplacement/index.html.twig', [
            'deplacements' => $deplacementRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_deplacement_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $deplacement = new Deplacement();
        $form = $this->createForm(DeplacementType::class, $deplacement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($deplacement);
            $entityManager->flush();

            return $this->redirectToRoute('app_deplacement_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('deplacement/new.html.twig', [
            'deplacement' => $deplacement,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_deplacement_show', methods: ['GET'])]
    public function show(Deplacement $deplacement): Response
    {
        return $this->render('deplacement/show.html.twig', [
            'deplacement' => $deplacement,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_deplacement_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Deplacement $deplacement, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(DeplacementType::class, $deplacement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_deplacement_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('deplacement/edit.html.twig', [
            'deplacement' => $deplacement,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_deplacement_delete', methods: ['POST'])]
    public function delete(Request $request, Deplacement $deplacement, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$deplacement->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($deplacement);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_deplacement_index', [], Response::HTTP_SEE_OTHER);
    }
}
