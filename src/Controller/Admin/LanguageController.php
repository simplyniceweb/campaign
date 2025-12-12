<?php

namespace App\Controller\Admin;

use App\Entity\Language;
use App\Form\Admin\LanguageType;
use App\Repository\LanguageRepository;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[Route('/admin/language')]
final class LanguageController extends AbstractController
{
    #[Route(name: 'app_admin_language_index', methods: ['GET'])]
    public function index(LanguageRepository $languageRepository): Response
    {
        return $this->render('admin/language/index.html.twig', [
            'controller_name' => 'LanguageController',
            'languages' => $languageRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_admin_language_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $language = new Language();
        $form = $this->createForm(LanguageType::class, $language);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $language->setViewStatus(5);
            $language->setCreatedAt(new \DateTimeImmutable());
            $entityManager->persist($language);
            $entityManager->flush();

            $this->addFlash('success', 'Language created successfully.');

            return $this->redirectToRoute('app_admin_language_index');
        }

        return $this->render('admin/language/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'app_admin_language_show', methods: ['GET'])]
    public function show(Language $language): Response
    {
        return $this->render('admin/language/show.html.twig', [
            'language' => $language,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_admin_language_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Language $language, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(LanguageType::class, $language);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $language->setUpdatedAt(new \DateTimeImmutable());
            $entityManager->persist($language);
            $entityManager->flush();

            $this->addFlash('success', 'Language updated successfully.');

            return $this->redirectToRoute('app_admin_language_index');
        }

        return $this->render('admin/language/edit.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'app_admin_language_delete', methods: ['POST'])]
    public function delete(Request $request, Language $language, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $language->getId(), $request->request->get('_token'))) {
            $language->setViewStatus(1);
            $language->setUpdatedAt(new \DateTimeImmutable());
            $entityManager->persist($language);
            $entityManager->flush();

            $this->addFlash('success', 'Language deleted successfully.');
        }

        return $this->redirectToRoute('app_admin_language_index');
    }

    #[Route('/{id}/restore', name: 'app_admin_language_restore', methods: ['POST'])]
    public function restore(Request $request, Language $language, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('restore' . $language->getId(), $request->request->get('_token'))) {
            $language->setViewStatus(5);
            $language->setUpdatedAt(new \DateTimeImmutable());
            $entityManager->persist($language);
            $entityManager->flush();

            $this->addFlash('success', 'Language restored successfully.');
        }

        return $this->redirectToRoute('app_admin_language_index');
    }
}
