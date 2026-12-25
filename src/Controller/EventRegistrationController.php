<?php

namespace App\Controller;

use App\Entity\Event;
use App\Entity\User;
use App\Entity\Registration;
use App\Repository\RegistrationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EventRegistrationController extends AbstractController
{
    #[Route('/event/{id}/register', name: 'app_event_registration', methods: ['POST'])]
    public function register(
        Event $event,
        RegistrationRepository $registrationRepository,
        EntityManagerInterface $entityManager
    ): Response {

        // Vérifier que l'utilisateur est connecté
        $this->denyAccessUnlessGranted('ROLE_USER');

        $user = $this->getUser();

        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }

        // Vérifier le token CSRF
        if (!$this->isCsrfTokenValid('register' . $event->getId(), $_POST['_token'] ?? '')) {
            throw $this->createAccessDeniedException('Token CSRF invalide.');
        }

        // Vérifier si l'utilisateur est déjà inscrit
        $existingRegistration = $registrationRepository->findOneByUserAndEvent($user, $event);

        if ($existingRegistration) {
            $this->addFlash('warning', 'Vous êtes déjà inscrit à cet événement.');

            return $this->redirectToRoute('app_event_list');
        }

        // Vérifier la capacité de l'événement
        $numberOfRegistrations = $registrationRepository->countByEvent($event);

        if ($numberOfRegistrations >= $event->getCapacity()) {
            $this->addFlash('danger', 'Désolé, cet événement est complet.');

            return $this->redirectToRoute('app_event_list');
        }

        // Créer l'inscription
        $registration = new Registration();
        $registration->setRegistrationDate(new \DateTime());
        $registration->setStatus('confirmed');
        $registration->setUser($user);
        $registration->setEvent($event);

        $entityManager->persist($registration);
        $entityManager->flush();

        $this->addFlash('success', 'Votre inscription a été effectuée avec succès !');

        return $this->redirectToRoute('app_event_list');
    }
}
