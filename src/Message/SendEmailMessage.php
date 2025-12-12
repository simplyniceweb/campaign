<?php

namespace App\Message;

class SendEmailMessage
{
    public function __construct(
        private int $campaignId,
        private string $recipientEmail,
        private ?string $recipientName = null,
        private int $subscriberId
    ) {}

    public function getCampaignId(): int
    {
        return $this->campaignId;
    }

    public function getRecipientEmail(): string
    {
        return $this->recipientEmail;
    }

    public function getRecipientName(): ?string
    {
        return $this->recipientName;
    }

    public function getSubscriberId(): int
    {
        return $this->subscriberId;
    }   
}
