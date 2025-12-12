<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\SubscriberRepository;

#[ORM\Entity(repositoryClass: SubscriberRepository::class)]
class Subscriber
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $email = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $firstName = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $lastName = null;

    #[ORM\Column(nullable: true)]
    private ?array $tags = null;

    #[ORM\ManyToOne(inversedBy: 'subscribers')]
    private ?MailingList $list = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\ManyToOne(inversedBy: 'subscribers')]
    private ?Language $language = null;

    #[ORM\Column]
    private ?int $viewStatus = 5;

    /**
     * @var Collection<int, CampaignClick>
     */
    #[ORM\OneToMany(targetEntity: CampaignClick::class, mappedBy: 'subscriber')]
    private Collection $campaignClicks;

    /**
     * @var Collection<int, CampaignDelivery>
     */
    #[ORM\OneToMany(targetEntity: CampaignDelivery::class, mappedBy: 'subscriber')]
    private Collection $campaignDeliveries;

    /**
     * @var Collection<int, CampaignOpen>
     */
    #[ORM\OneToMany(targetEntity: CampaignOpen::class, mappedBy: 'subscriber')]
    private Collection $campaignOpens;

    #[ORM\Column(length: 255)]
    private ?string $unsubscribe_token = null;

    #[ORM\ManyToOne(inversedBy: 'subscriber')]
    private ?Client $client = null;

    public function __construct()
    {
        $this->campaignClicks = new ArrayCollection();
        $this->campaignDeliveries = new ArrayCollection();
        $this->campaignOpens = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(?string $firstName): static
    {
        $this->firstName = $firstName;

        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(?string $lastName): static
    {
        $this->lastName = $lastName;

        return $this;
    }

    public function getTags(): ?array
    {
        return $this->tags;
    }

    public function setTags(?array $tags): static
    {
        $this->tags = $tags;

        return $this;
    }

    public function getList(): ?MailingList
    {
        return $this->list;
    }

    public function setList(?MailingList $list): static
    {
        $this->list = $list;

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

    public function getLanguage(): ?Language
    {
        return $this->language;
    }

    public function setLanguage(?Language $language): static
    {
        $this->language = $language;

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
            $campaignClick->setSubscriber($this);
        }

        return $this;
    }

    public function removeCampaignClick(CampaignClick $campaignClick): static
    {
        if ($this->campaignClicks->removeElement($campaignClick)) {
            // set the owning side to null (unless already changed)
            if ($campaignClick->getSubscriber() === $this) {
                $campaignClick->setSubscriber(null);
            }
        }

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
            $campaignDelivery->setSubscriber($this);
        }

        return $this;
    }

    public function removeCampaignDelivery(CampaignDelivery $campaignDelivery): static
    {
        if ($this->campaignDeliveries->removeElement($campaignDelivery)) {
            // set the owning side to null (unless already changed)
            if ($campaignDelivery->getSubscriber() === $this) {
                $campaignDelivery->setSubscriber(null);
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
            $campaignOpen->setSubscriber($this);
        }

        return $this;
    }

    public function removeCampaignOpen(CampaignOpen $campaignOpen): static
    {
        if ($this->campaignOpens->removeElement($campaignOpen)) {
            // set the owning side to null (unless already changed)
            if ($campaignOpen->getSubscriber() === $this) {
                $campaignOpen->setSubscriber(null);
            }
        }

        return $this;
    }

    public function getUnsubscribeToken(): ?string
    {
        return $this->unsubscribe_token;
    }

    public function setUnsubscribeToken(string $unsubscribe_token): static
    {
        $this->unsubscribe_token = $unsubscribe_token;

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
}
