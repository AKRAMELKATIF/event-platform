<?php

namespace App\Controller;

use App\Entity\Event;
use App\Form\EventType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EventManagementController extends AbstractController
{
    #[Route('/event/management', name: 'app_event_management')]
    public function index(
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $event = new Event();

        $form = $this->createForm(EventType::class, $event);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($event);
            $entityManager->flush();

            return $this->redirectToRoute('app_event_management');
        }

        return $this->render('event_management/index.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
