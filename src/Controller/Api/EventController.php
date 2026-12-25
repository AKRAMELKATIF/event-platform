<?php

namespace App\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EventController extends AbstractController
{
    #[Route('/api/events', name: 'app_api_events', methods: ['GET'])]
    public function index(): Response
    {
        return $this->json([
            'message' => 'Bienvenue dans Event Platform API',
            'events' => []
        ]);
    }
}
