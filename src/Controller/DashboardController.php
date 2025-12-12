<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/user/dashboard')]
final class DashboardController extends AbstractController
{
    #[Route(name: 'app_user_dashboard', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('dashboard/index.html.twig', [
            'view' => 'client',
            'controller_name' => 'Dashboard',
        ]);
    }
}
