<?php

namespace App\Controller;

use App\Repository\RegistrationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MyRegistrationsController extends AbstractController
{
    #[Route('/my-registrations', name: 'app_my_registrations')]
    public function index(RegistrationRepository $registrationRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $user = $this->getUser();

        $registrations = $registrationRepository->findBy(
            ['user' => $user],
            ['registrationDate' => 'DESC']
        );

        return $this->render('my_registrations/index.html.twig', [
            'registrations' => $registrations,
        ]);
    }
}
