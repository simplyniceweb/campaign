<?php

namespace App\EventSubscriber;

use App\Entity\ClientOwnedEntityInterface;
use App\Entity\User;
use Doctrine\ORM\Events;
use Symfony\Bundle\SecurityBundle\Security;
use Doctrine\Common\EventSubscriber;

class AssignClientSubscriber implements EventSubscriber
{
    public function __construct(private Security $security) {}

    public function getSubscribedEvents(): array
    {
        return [Events::prePersist];
    }

    public function prePersist(object $entity): void
    {
        if (!$entity instanceof ClientOwnedEntityInterface) {
            return;
        }

        $user = $this->security->getUser();

        if ($user instanceof User) {
            $entity->setClient($user->getClient());
        }
    }
}