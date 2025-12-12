<?php

namespace App\Controller;

use App\Entity\CampaignDelivery;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

final class SendGridWebhookController extends AbstractController
{    
    public function __construct(private EntityManagerInterface $em) {}

    #[Route('/webhook/sendgrid', name: 'app_webhook_sendgrid')]
    public function index(Request $request): Response
    {
        $events = json_decode($request->getContent(), true);

        if (!is_array($events)) {
            return new Response('Invalid', 400);
        }

        foreach ($events as $event) {
            if (!isset($event['sg_message_id'])) {
                continue;
            }

            // sg_message_id example: “abc123.xyz-12345”
            $msgId = explode('.', $event['sg_message_id'])[0];

            /** @var CampaignDelivery|null $delivery */
            $delivery = $this->em->getRepository(CampaignDelivery::class)
                ->findOneBy(['messageId' => $msgId]);

            if (!$delivery) {
                continue;
            }

            switch ($event['event']) {
                case 'delivered':
                    $delivery->setSentAt(new \DateTimeImmutable());
                    $delivery->setStatus('delivered');
                    break;

                case 'open':
                    $delivery->setOpenedCount($delivery->getOpenedCount() + 1);
                    if ($delivery->getFirstOpenedAt() === null) {
                        $delivery->setFirstOpenedAt(new \DateTimeImmutable());
                    }
                    $delivery->setStatus('opened');
                    break;

                case 'click':
                    $delivery->setClickedCount($delivery->getClickedCount() + 1);
                    if ($delivery->getFirstClickedAt() === null) {
                        $delivery->setFirstClickedAt(new \DateTimeImmutable());
                    }
                    $delivery->setStatus('clicked');
                    break;

                case 'bounce':
                    $delivery->setStatus('bounced');
                    $delivery->setBounceReason($event['reason'] ?? 'unknown');
                    $delivery->setBouncedAt(new \DateTimeImmutable());
                    break;

                case 'dropped':
                    $delivery->setStatus('dropped');
                    $delivery->setBounceReason($event['reason'] ?? 'unknown');
                    break;

                case 'blocked':
                    $delivery->setStatus('blocked');
                    $delivery->setBounceReason($event['reason'] ?? 'unknown');
                    break;

                case 'deferred':
                    $delivery->setStatus('deferred');
                    break;

                case 'spamreport':
                    $delivery->setStatus('spamreport');
                    $delivery->setSpamReportedAt(new \DateTimeImmutable());
                    break;
            }

            $this->em->persist($delivery);
        }

        $this->em->flush();

        return new Response('OK', 200);
    }
}
