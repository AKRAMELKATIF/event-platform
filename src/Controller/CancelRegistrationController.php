<?php

namespace App\Controller;

use App\Entity\Registration;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CancelRegistrationController extends AbstractController
{
    #[Route('/registration/{id}/cancel', name: 'app_cancel_registration', methods: ['POST'])]
    public function cancel(
        Registration $registration,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {

        // Vérifier que l'utilisateur est connecté
        $this->denyAccessUnlessGranted('ROLE_USER');

        // Vérifier que l'inscription appartient à l'utilisateur connecté
        if ($registration->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        // Vérifier le token CSRF
        if (!$this->isCsrfTokenValid(
            'cancel' . $registration->getId(),
            $request->request->get('_token')
        )) {
            throw $this->createAccessDeniedException('Token CSRF invalide.');
        }

        // Supprimer l'inscription
        $entityManager->remove($registration);
        $entityManager->flush();

        $this->addFlash('success', 'Votre inscription a été annulée.');

        return $this->redirectToRoute('app_my_registrations');
    }
}
