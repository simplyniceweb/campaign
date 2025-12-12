<?php

namespace App\Security\Voter;

use App\Entity\Campaign;

final class CampaignVoter extends ClientOwnedVoter
{
    public const VIEW = 'POST_VIEW';
    public const EDIT = 'POST_EDIT';

    protected function getSupportedClass(): string
    {
        return Campaign::class;
    }

    protected function getSupportedAttributes(): array
    {
        return [self::VIEW, self::EDIT];
    }
}