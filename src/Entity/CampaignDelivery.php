<?php

namespace App\Entity;

use App\Entity\Campaign;
use App\Entity\Subscriber;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\CampaignDeliveryRepository;

#[ORM\Entity(repositoryClass: CampaignDeliveryRepository::class)]
class CampaignDelivery
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'campaignDeliveries')]
    private ?Campaign $campaign = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $email = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $name = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $status = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $errorMessage = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $sentAt = null;

    #[ORM\ManyToOne(inversedBy: 'campaignDeliveries')]
    private ?Subscriber $subscriber = null;

    #[ORM\Column(nullable: true)]
    private ?string $message_id = null;

    #[ORM\Column(nullable: true)]
    private ?int $opened_count = 0;

    #[ORM\Column(nullable: true)]
    private ?int $clicked_count = 0;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $first_opened_at = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $first_clicked_at = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $bounce_reason = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $bounced_at = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $spam_reported_at = null;

    public function __construct(Campaign $campaign, Subscriber $subscriber)
    {
        $this->campaign = $campaign;
        $this->subscriber = $subscriber;
        $this->email = $subscriber->getEmail();
        $this->name = trim($subscriber->getFirstName().' '.$subscriber->getLastName());
        $this->status = 'queued';
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCampaign(): ?Campaign
    {
        return $this->campaign;
    }

    public function setCampaign(?Campaign $campaign): static
    {
        $this->campaign = $campaign;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getErrorMessage(): ?string
    {
        return $this->errorMessage;
    }

    public function setErrorMessage(?string $errorMessage): static
    {
        $this->errorMessage = $errorMessage;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getSentAt(): ?\DateTimeImmutable
    {
        return $this->sentAt;
    }

    public function setSentAt(?\DateTimeImmutable $sentAt): static
    {
        $this->sentAt = $sentAt;

        return $this;
    }

    public function getSubscriber(): ?Subscriber
    {
        return $this->subscriber;
    }

    public function setSubscriber(?Subscriber $subscriber): static
    {
        $this->subscriber = $subscriber;

        return $this;
    }

    public function getMessageId(): ?string
    {
        return $this->message_id;
    }

    public function setMessageId(?string $message_id): static
    {
        $this->message_id = $message_id;

        return $this;
    }

    public function getOpenedCount(): ?int
    {
        return $this->opened_count;
    }

    public function setOpenedCount(?int $opened_count): static
    {
        $this->opened_count = $opened_count;

        return $this;
    }

    public function getClickedCount(): ?int
    {
        return $this->clicked_count;
    }

    public function setClickedCount(?int $clicked_count): static
    {
        $this->clicked_count = $clicked_count;

        return $this;
    }

    public function getFirstOpenedAt(): ?\DateTimeImmutable
    {
        return $this->first_opened_at;
    }

    public function setFirstOpenedAt(?\DateTimeImmutable $first_opened_at): static
    {
        $this->first_opened_at = $first_opened_at;

        return $this;
    }

    public function getFirstClickedAt(): ?\DateTimeImmutable
    {
        return $this->first_clicked_at;
    }

    public function setFirstClickedAt(?\DateTimeImmutable $first_clicked_at): static
    {
        $this->first_clicked_at = $first_clicked_at;

        return $this;
    }

    public function getBounceReason(): ?string
    {
        return $this->bounce_reason;
    }

    public function setBounceReason(?string $bounce_reason): static
    {
        $this->bounce_reason = $bounce_reason;

        return $this;
    }

    public function getBouncedAt(): ?\DateTimeImmutable
    {
        return $this->bounced_at;
    }

    public function setBouncedAt(?\DateTimeImmutable $bounced_at): static
    {
        $this->bounced_at = $bounced_at;

        return $this;
    }

    public function getSpamReportedAt(): ?\DateTimeImmutable
    {
        return $this->spam_reported_at;
    }

    public function setSpamReportedAt(?\DateTimeImmutable $spam_reported_at): static
    {
        $this->spam_reported_at = $spam_reported_at;

        return $this;
    }
}
