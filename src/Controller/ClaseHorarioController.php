<?php

namespace App\Controller;

use App\Entity\ClaseHorario;
use App\Form\ClaseHorarioType;
use App\Repository\ClaseHorarioRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/clase/horario')]
class ClaseHorarioController extends AbstractController
{
    #[Route('/', name: 'app_clase_horario_index', methods: ['GET'])]
    public function index(ClaseHorarioRepository $claseHorarioRepository): Response
    {
        return $this->render('clase_horario/index.html.twig', [
            'clase_horarios' => $claseHorarioRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_clase_horario_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $claseHorario = new ClaseHorario();
        $form = $this->createForm(ClaseHorarioType::class, $claseHorario);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($claseHorario);
            $entityManager->flush();

            return $this->redirectToRoute('app_clase_horario_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('clase_horario/new.html.twig', [
            'clase_horario' => $claseHorario,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_clase_horario_show', methods: ['GET'])]
    public function show(ClaseHorario $claseHorario): Response
    {
        return $this->render('clase_horario/show.html.twig', [
            'clase_horario' => $claseHorario,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_clase_horario_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, ClaseHorario $claseHorario, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ClaseHorarioType::class, $claseHorario);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_clase_horario_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('clase_horario/edit.html.twig', [
            'clase_horario' => $claseHorario,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_clase_horario_delete', methods: ['POST'])]
    public function delete(Request $request, ClaseHorario $claseHorario, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$claseHorario->getId(), $request->request->get('_token'))) {
            $entityManager->remove($claseHorario);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_clase_horario_index', [], Response::HTTP_SEE_OTHER);
    }
}
