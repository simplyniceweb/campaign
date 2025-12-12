<?php

namespace App\Service;

use App\Entity\Campaign;
use App\Entity\CampaignDelivery;
use App\Message\SendEmailMessage;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;

class CampaignService
{
    public function __construct(
        private MessageBusInterface $bus,
        private EntityManagerInterface $entityManager,
    ) {}

    public function sendCampaign(Campaign $campaign): void
    {
        $sentSubscribers = [];
        foreach ($campaign->getLists() as $list) {
            foreach ($list->getSubscribers() as $subscriber) {
                // Avoid duplicates (same subscriber can be in multiple lists)
                if (isset($sentSubscribers[$subscriber->getEmail()])) {
                    continue;
                }

                $sentSubscribers[$subscriber->getEmail()] = true;

                $fullName = $subscriber->getFirstName() . ' ' . $subscriber->getLastName();
                $delivery = new CampaignDelivery($campaign, $subscriber);
                $this->entityManager->persist($delivery);

                $this->bus->dispatch(new SendEmailMessage(
                    $campaign->getId(),
                    $subscriber->getEmail(),
                    $fullName ? trim($fullName) : null,
                    $subscriber->getId()
                ));
            }
        }

        $campaign->setStatus('success');
        $this->entityManager->persist($campaign);
        $this->entityManager->flush();
    }
}