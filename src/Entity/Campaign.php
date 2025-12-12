<?php

namespace App\Entity;

use App\Repository\CampaignRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CampaignRepository::class)]
class Campaign implements ClientOwnedEntityInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $subject = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $scheduledAt = null;

    #[ORM\Column(length: 20)]
    private ?string $status = 'queued'; // queued, send_immediately, scheduled, failed, success

    #[ORM\ManyToOne(inversedBy: 'campaigns')]
    private ?Client $client = null;

    /**
     * @var Collection<int, MailingList>
     */
    #[ORM\ManyToMany(targetEntity: MailingList::class, inversedBy: 'campaigns')]
    private Collection $lists;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column]
    private ?int $viewStatus = 5;

    #[ORM\ManyToOne(inversedBy: 'campaigns')]
    private ?Template $template = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $fromEmail = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $fromName = null;

    /**
     * @var Collection<int, CampaignDelivery>
     */
    #[ORM\OneToMany(targetEntity: CampaignDelivery::class, mappedBy: 'campaign')]
    private Collection $campaignDeliveries;

    /**
     * @var Collection<int, CampaignClick>
     */
    #[ORM\OneToMany(targetEntity: CampaignClick::class, mappedBy: 'campaign')]
    private Collection $campaignClicks;

    /**
     * @var Collection<int, CampaignOpen>
     */
    #[ORM\OneToMany(targetEntity: CampaignOpen::class, mappedBy: 'campaign')]
    private Collection $campaignOpens;

    public function __construct()
    {
        $this->lists = new ArrayCollection();
        $this->campaignDeliveries = new ArrayCollection();
        $this->campaignClicks = new ArrayCollection();
        $this->campaignOpens = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSubject(): ?string
    {
        return $this->subject;
    }

    public function setSubject(string $subject): static
    {
        $this->subject = $subject;

        return $this;
    }

    public function getScheduledAt(): ?\DateTimeImmutable
    {
        return $this->scheduledAt;
    }

    public function setScheduledAt(?\DateTimeImmutable $scheduledAt): static
    {
        $this->scheduledAt = $scheduledAt;

        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getClient(): ?Client
    {
        return $this->client;
    }

    public function setClient(?Client $client): static
    {
        $this->client = $client;

        return $this;
    }

    /**
     * @return Collection<int, MailingList>
     */
    public function getLists(): Collection
    {
        return $this->lists;
    }

    public function addList(MailingList $list): static
    {
        if (!$this->lists->contains($list)) {
            $this->lists->add($list);
        }

        return $this;
    }

    public function removeList(MailingList $list): static
    {
        $this->lists->removeElement($list);

        return $this;
    }

    /**
     * Get the value of createdAt
     *
     * @return ?\DateTimeImmutable
     */
    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    /**
     * Set the value of createdAt
     *
     * @param ?\DateTimeImmutable $createdAt
     *
     * @return self
     */
    public function setCreatedAt(?\DateTimeImmutable $createdAt): self
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    /**
     * Get the value of updatedAt
     *
     * @return ?\DateTimeImmutable
     */
    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    /**
     * Set the value of updatedAt
     *
     * @param ?\DateTimeImmutable $updatedAt
     *
     * @return self
     */
    public function setUpdatedAt(?\DateTimeImmutable $updatedAt): self
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    /**
     * Get the value of viewStatus
     *
     * @return ?int
     */
    public function getViewStatus(): ?int
    {
        return $this->viewStatus;
    }

    /**
     * Set the value of viewStatus
     *
     * @param ?int $viewStatus
     *
     * @return self
     */
    public function setViewStatus(?int $viewStatus): self
    {
        $this->viewStatus = $viewStatus;

        return $this;
    }

    public function getTemplate(): ?Template
    {
        return $this->template;
    }

    public function setTemplate(?Template $template): static
    {
        $this->template = $template;

        return $this;
    }

    public function getFromEmail(): ?string
    {
        return $this->fromEmail;
    }

    public function setFromEmail(?string $fromEmail): static
    {
        $this->fromEmail = $fromEmail;

        return $this;
    }

    public function getFromName(): ?string
    {
        return $this->fromName;
    }

    public function setFromName(?string $fromName): static
    {
        $this->fromName = $fromName;

        return $this;
    }

    /**
     * @return Collection<int, CampaignDelivery>
     */
    public function getCampaignDeliveries(): Collection
    {
        return $this->campaignDeliveries;
    }

    public function addCampaignDelivery(CampaignDelivery $campaignDelivery): static
    {
        if (!$this->campaignDeliveries->contains($campaignDelivery)) {
            $this->campaignDeliveries->add($campaignDelivery);
            $campaignDelivery->setCampaign($this);
        }

        return $this;
    }

    public function removeCampaignDelivery(CampaignDelivery $campaignDelivery): static
    {
        if ($this->campaignDeliveries->removeElement($campaignDelivery)) {
            // set the owning side to null (unless already changed)
            if ($campaignDelivery->getCampaign() === $this) {
                $campaignDelivery->setCampaign(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, CampaignClick>
     */
    public function getCampaignClicks(): Collection
    {
        return $this->campaignClicks;
    }

    public function addCampaignClick(CampaignClick $campaignClick): static
    {
        if (!$this->campaignClicks->contains($campaignClick)) {
            $this->campaignClicks->add($campaignClick);
            $campaignClick->setCampaign($this);
        }

        return $this;
    }

    public function removeCampaignClick(CampaignClick $campaignClick): static
    {
        if ($this->campaignClicks->removeElement($campaignClick)) {
            // set the owning side to null (unless already changed)
            if ($campaignClick->getCampaign() === $this) {
                $campaignClick->setCampaign(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, CampaignOpen>
     */
    public function getCampaignOpens(): Collection
    {
        return $this->campaignOpens;
    }

    public function addCampaignOpen(CampaignOpen $campaignOpen): static
    {
        if (!$this->campaignOpens->contains($campaignOpen)) {
            $this->campaignOpens->add($campaignOpen);
            $campaignOpen->setCampaign($this);
        }

        return $this;
    }

    public function removeCampaignOpen(CampaignOpen $campaignOpen): static
    {
        if ($this->campaignOpens->removeElement($campaignOpen)) {
            // set the owning side to null (unless already changed)
            if ($campaignOpen->getCampaign() === $this) {
                $campaignOpen->setCampaign(null);
            }
        }

        return $this;
    }
}
