<?php

namespace App\Security\Voter;

use App\Entity\User;
use App\Entity\ClientOwnedEntityInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

abstract class ClientOwnedVoter extends Voter
{
    /**
     * The name of the supported entity class (e.g., Campaign::class)
     */
    abstract protected function getSupportedClass(): string;

    /**
     * Attributes this voter supports (e.g., ['VIEW', 'EDIT'])
     */
    abstract protected function getSupportedAttributes(): array;

    protected function supports(string $attribute, mixed $subject): bool
    {
        $class = $this->getSupportedClass();

        return in_array($attribute, $this->getSupportedAttributes(), true)
            && $subject instanceof $class;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();

        if (!$user instanceof User || !$subject instanceof ClientOwnedEntityInterface) {
            return false;
        }

        return $user->getClient() === $subject->getClient();
    }
}