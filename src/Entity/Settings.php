<?php

namespace App\Entity;

use App\Repository\SettingsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SettingsRepository::class)]
class Settings
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(nullable: true)]
    private ?int $max_subscriber = null;

    #[ORM\Column(nullable: true)]
    private ?int $max_campaign_per_month = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMaxSubscriber(): ?int
    {
        return $this->max_subscriber;
    }

    public function setMaxSubscriber(?int $max_subscriber): static
    {
        $this->max_subscriber = $max_subscriber;

        return $this;
    }

    public function getMaxCampaignPerMonth(): ?int
    {
        return $this->max_campaign_per_month;
    }

    public function setMaxCampaignPerMonth(?int $max_campaign_per_month): static
    {
        $this->max_campaign_per_month = $max_campaign_per_month;

        return $this;
    }
}
