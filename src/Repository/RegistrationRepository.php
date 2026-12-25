<?php

namespace App\Repository;

use App\Entity\Registration;
use App\Entity\Event;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class RegistrationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Registration::class);
    }

    // Compter les inscriptions d'un événement
    public function countByEvent(Event $event): int
    {
        return $this->count([
            'event' => $event
        ]);
    }

    // Vérifier si l'utilisateur est déjà inscrit
    public function findOneByUserAndEvent(User $user, Event $event): ?Registration
    {
        return $this->findOneBy([
            'user' => $user,
            'event' => $event
        ]);
    }
}
