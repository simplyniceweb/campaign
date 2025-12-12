<?php

namespace App\Controller\Admin;

use App\Entity\Template;
use App\Form\Admin\TemplateType;
use App\Repository\TemplateRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[Route('/admin/template')]
final class TemplateController extends AbstractController
{
    #[Route(name: 'app_admin_template_index', methods: ['GET'])]
    public function index(TemplateRepository $templateRepository): Response
    {
        return $this->render('admin/template/index.html.twig', [
            'templates' => $templateRepository->findBy(['isDefault' => true]),
        ]);
    }

    #[Route('/new', name: 'app_admin_template_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $template = new Template();
        $form = $this->createForm(TemplateType::class, $template);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $template->setCreatedAt(new \DateTimeImmutable());
            $template->setIsDefault(true);
            $template->setViewStatus(5);
            $entityManager->persist($template);
            $entityManager->flush();

            return $this->redirectToRoute('app_admin_template_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/template/new.html.twig', [
            'template' => $template,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_admin_template_show', methods: ['GET'])]
    public function show(Template $template): Response
    {
        return $this->render('admin/template/show.html.twig', [
            'template' => $template,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_admin_template_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Template $template, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(TemplateType::class, $template);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            if ($form->isValid()) {
                $template->setIsDefault(true);
                $template->setUpdatedAt(new \DateTimeImmutable());
                $entityManager->flush();

            return $this->redirectToRoute('app_admin_template_index', [], Response::HTTP_SEE_OTHER);
            } else {
                dd($form->getErrors(true, false));
            }
        }

        return $this->render('admin/template/edit.html.twig', [
            'template' => $template,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_admin_template_delete', methods: ['POST'])]
    public function delete(Request $request, Template $template, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$template->getId(), $request->getPayload()->getString('_token'))) {
            $template->setViewStatus(1);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_admin_template_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{id}/preview', name: 'app_admin_template_preview')]
    public function preview(Template $template, HtmlSanitizerInterface $htmlSanitizer): Response
    {
        $cleanHtml = $htmlSanitizer->sanitize($template->getHtmlContent());
        $decodedHtml = html_entity_decode($cleanHtml, ENT_QUOTES, 'UTF-8');

        return new Response(
            $decodedHtml,
            200,
            ['Content-Type' => 'text/html']
        );
    }
}
