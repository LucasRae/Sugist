<?php

namespace App\Controller;

use App\Entity\Evaluacion;
use App\Form\EvaluacionType;
use App\Repository\EvaluacionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/evaluacion')]
class EvaluacionController extends AbstractController
{
    #[Route('/', name: 'app_evaluacion_index', methods: ['GET'])]
    public function index(EvaluacionRepository $evaluacionRepository): Response
    {
        return $this->render('evaluacion/index.html.twig', [
            'evaluacions' => $evaluacionRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_evaluacion_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $evaluacion = new Evaluacion();
        $form = $this->createForm(EvaluacionType::class, $evaluacion);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($evaluacion);
            $entityManager->flush();

            return $this->redirectToRoute('app_evaluacion_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('evaluacion/new.html.twig', [
            'evaluacion' => $evaluacion,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_evaluacion_show', methods: ['GET'])]
    public function show(Evaluacion $evaluacion): Response
    {
        return $this->render('evaluacion/show.html.twig', [
            'evaluacion' => $evaluacion,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_evaluacion_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Evaluacion $evaluacion, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(EvaluacionType::class, $evaluacion);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_evaluacion_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('evaluacion/edit.html.twig', [
            'evaluacion' => $evaluacion,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_evaluacion_delete', methods: ['POST'])]
    public function delete(Request $request, Evaluacion $evaluacion, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$evaluacion->getId(), $request->request->get('_token'))) {
            $entityManager->remove($evaluacion);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_evaluacion_index', [], Response::HTTP_SEE_OTHER);
    }
}
