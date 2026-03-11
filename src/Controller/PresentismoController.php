<?php

namespace App\Controller;

use App\Entity\Presentismo;
use App\Form\PresentismoType;
use App\Repository\PresentismoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/presentismo')]
class PresentismoController extends AbstractController
{
    #[Route('/', name: 'app_presentismo_index', methods: ['GET'])]
    public function index(PresentismoRepository $presentismoRepository): Response
    {
        return $this->render('presentismo/index.html.twig', [
            'presentismos' => $presentismoRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_presentismo_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $presentismo = new Presentismo();
        $form = $this->createForm(PresentismoType::class, $presentismo);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($presentismo);
            $entityManager->flush();

            return $this->redirectToRoute('app_presentismo_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('presentismo/new.html.twig', [
            'presentismo' => $presentismo,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_presentismo_show', methods: ['GET'])]
    public function show(Presentismo $presentismo): Response
    {
        return $this->render('presentismo/show.html.twig', [
            'presentismo' => $presentismo,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_presentismo_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Presentismo $presentismo, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(PresentismoType::class, $presentismo);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_presentismo_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('presentismo/edit.html.twig', [
            'presentismo' => $presentismo,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_presentismo_delete', methods: ['POST'])]
    public function delete(Request $request, Presentismo $presentismo, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$presentismo->getId(), $request->request->get('_token'))) {
            $entityManager->remove($presentismo);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_presentismo_index', [], Response::HTTP_SEE_OTHER);
    }
}
