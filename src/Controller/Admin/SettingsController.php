<?php

namespace App\Controller\Admin;

use Dom\Entity;
use App\Entity\Settings;
use App\Form\SettingsType;
use App\Repository\SettingsRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

final class SettingsController extends AbstractController
{
    #[Route('/admin/settings', name: 'app_admin_setting_index')]
    public function index(SettingsRepository $settingsRepository): Response
    {
        $settings = $settingsRepository->findBy(['id' => 1]);

        return $this->render('admin/settings/index.html.twig', [
            'controller_name' => 'SettingsController',
            'settings' => $settings,
        ]);
    }

    #[Route('/admin/settings/new', name: 'app_admin_setting_new')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $settings = new Settings();
        $form = $this->createForm(SettingsType::class, $settings);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($settings);
            $entityManager->flush();

            $this->addFlash('success', 'Settings created successfully.');

            return $this->redirectToRoute('app_admin_setting_index');
        }

        return $this->render('admin/settings/new.html.twig', [
            'controller_name' => 'SettingsController',
            'form' => $form->createView(),
        ]);
    }

    #[Route('/admin/settings/{id}', name: 'app_admin_setting_show', methods: ['GET'])]
    public function show(Settings $setting): Response
    {
        return $this->render('admin/settings/show.html.twig', [
            'controller_name' => 'SettingsController',
            'setting' => $setting,
        ]);
    }

    #[Route('/admin/settings/{id}/edit', name: 'app_admin_setting_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Settings $setting, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(SettingsType::class, $setting);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Settings updated successfully.');

            return $this->redirectToRoute('app_admin_setting_index');
        }

        return $this->render('admin/settings/edit.html.twig', [
            'controller_name' => 'SettingsController',
            'form' => $form->createView(),
        ]);
    }
    #[Route('/admin/settings/{id}/delete', name: 'app_admin_setting_delete', methods: ['POST'])]
    public function delete(Request $request, Settings $setting, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$setting->getId(), $request->request->get('_token'))) {
            $entityManager->remove($setting);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_admin_setting_index');
    }
}