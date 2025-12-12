<?php

namespace App\Security\Voter;

use App\Entity\MailingList;

class MailingListVoter extends ClientOwnedVoter
{
    public const VIEW = 'LIST_VIEW';
    public const EDIT = 'LIST_EDIT';

    protected function getSupportedClass(): string
    {
        return MailingList::class;
    }

    protected function getSupportedAttributes(): array
    {
        return [self::VIEW, self::EDIT];
    }
}