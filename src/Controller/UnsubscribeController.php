<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class UnsubscribeController extends AbstractController
{
    #[Route('/unsubscribe/{mailingList}/{token}', name: 'app_unsubscribe')]
    public function index($mailingList, $token): Response
    {
        return new Response('Unsubscribe from mailing list ' . htmlspecialchars($mailingList) . ' with token ' . htmlspecialchars($token));
    }
}
