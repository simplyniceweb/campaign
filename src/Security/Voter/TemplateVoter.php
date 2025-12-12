<?php

namespace App\Security\Voter;

use App\Entity\Template;

class TemplateVoter extends ClientOwnedVoter
{
    public const VIEW = 'TEMPLATE_VIEW';
    public const EDIT = 'TEMPLATE_EDIT';

    protected function getSupportedClass(): string
    {
        return Template::class;
    }

    protected function getSupportedAttributes(): array
    {
        return [self::VIEW, self::EDIT];
    }
}