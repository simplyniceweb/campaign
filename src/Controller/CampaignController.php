<?php

namespace App\Controller;

use Dom\Entity;
use DateTimeImmutable;
use App\Entity\Campaign;
use App\Form\CampaignType;
use App\Entity\CampaignDelivery;
use App\Entity\User;
use App\Message\SendEmailMessage;
use App\Repository\CampaignRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[Route('/user/campaign')]
final class CampaignController extends AbstractController
{
    public function __construct(
        private User $user,
        private Security $security,
        private MessageBusInterface $bus
    ) {
        /** @var \App\Entity\User $user */
        $this->user = $this->security->getUser();
    }

    #[Route(name: 'app_campaign_index', methods: ['GET'])]
    public function index(CampaignRepository $campaignRepository): Response
    {
        $client = $this->user->getClient();

        $campaigns = $campaignRepository->findBy(['client' => $client, 'viewStatus' => 5]);
        if (!$campaigns) {
            $this->addFlash('info', 'No campaigns found for your client.');
        }

        return $this->render('campaign/index.html.twig', [
            'campaigns' => $campaigns,
        ]);
    }

    #[Route('/new', name: 'app_campaign_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $campaign = new Campaign();

        $client = $this->user->getClient();

        $form = $this->createForm(CampaignType::class, $campaign, [
            'client' => $client,
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $status = 'scheduled';
            if ($form->get('scheduledAt')->getData() === null) {
                $status = $form->get('send_immediately')->getData() === true 
                    ? 'send_immediately' 
                    : 'queued';
            }

            $campaign->setClient($client);
            $campaign->setStatus($status);
            $campaign->setCreatedAt(new DateTimeImmutable());

            $entityManager->persist($campaign);
            $entityManager->flush();

            if ($status === 'send_immediately') {
                $this->sendCampaign($campaign, $this->bus, $entityManager);
            }

            return $this->redirectToRoute('app_campaign_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('campaign/new.html.twig', [
            'campaign' => $campaign,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_campaign_show', methods: ['GET'])]
    public function show(Campaign $campaign): Response
    {
        $this->denyAccessUnlessGranted('POST_VIEW', $campaign);

        // dd($campaign->getHtmlContent()); // to avoid lazy loading issues in the template

        return $this->render('campaign/show.html.twig', [
            'campaign' => $campaign,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_campaign_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Campaign $campaign, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('POST_EDIT', $campaign);

        $client = $this->user->getClient();

        $form = $this->createForm(CampaignType::class, $campaign, [
            'client' => $client,
            'status' => $campaign->getStatus(),
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            if ($form->isValid()) {
                $status = 'scheduled';
                if ($form->get('scheduledAt')->getData() === null) {
                    $status = $form->get('send_immediately')->getData() === true
                        ? 'send_immediately' 
                        : 'queued';
                }

                $campaign->setStatus($status);
                $campaign->setUpdatedAt(new DateTimeImmutable());
                $entityManager->persist($campaign);
                $entityManager->flush();

                if ($status === 'send_immediately') {
                    $this->sendCampaign($campaign, $this->bus, $entityManager);
                }

                return $this->redirectToRoute('app_campaign_index', [], Response::HTTP_SEE_OTHER);
            } else {
                dd($form->getErrors(true, false));
            }
        }

        return $this->render('campaign/edit.html.twig', [
            'campaign' => $campaign,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_campaign_delete', methods: ['POST'])]
    public function delete(Request $request, Campaign $campaign, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('POST_EDIT', $campaign);

        if ($this->isCsrfTokenValid('delete'.$campaign->getId(), $request->getPayload()->getString('_token'))) {
            // $entityManager->remove($campaign);
            $campaign->setViewStatus(1);
            $campaign->setUpdatedAt(new DateTimeImmutable());
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_campaign_index', [], Response::HTTP_SEE_OTHER);
    }

    public function sendCampaign(Campaign $campaign, MessageBusInterface $bus, EntityManagerInterface $entityManager): void
    {
        // If user select 2 lists with same subscribers
        // Avoid sending multiple emails to same subscriber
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
                $entityManager->persist($delivery);

                $bus->dispatch(new SendEmailMessage(
                    $campaign->getId(),
                    $subscriber->getEmail(),
                    $fullName ? trim($fullName) : null,
                    $subscriber->getId()
                ));
            }
        }

        $campaign->setStatus('success');
        $entityManager->persist($campaign);
        $entityManager->flush();
    }
}
