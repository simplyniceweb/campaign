<?php

namespace App\MessageHandler;

use SendGrid;
use Psr\Log\LoggerInterface;
use App\Entity\CampaignDelivery;
use App\Message\SendEmailMessage;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class SendEmailMessageHandler
{
    public function __construct(
        private string $sendgridApiKey,
        private EntityManagerInterface $em,
        private LoggerInterface $logger
    ) {}

    public function __invoke(SendEmailMessage $message): void
    {
        $delivery = $this->em->getRepository(CampaignDelivery::class)->findOneBy([
            'campaign' => $message->getCampaignId(),
            'email' => $message->getRecipientEmail(),
        ]);

        if (!$delivery) {
            $this->logger->warning("No delivery record found", [
                'campaign' => $message->getCampaignId(),
                'email' => $message->getRecipientEmail(),
            ]);

            return;
        }

        $campaign = $delivery->getCampaign();
        $subscriber = $delivery->getSubscriber();
        $template = $campaign->getTemplate();

        if (!$campaign || !$template) {
            $this->logger->warning("Invalid campaign or template", [
                'campaign' => $message->getCampaignId(),
                'email' => $message->getRecipientEmail(),
            ]);
            return;
        }

        $text = $template->getTextContent();
        $html = html_entity_decode($template->getHtmlContent());

        $email = new \SendGrid\Mail\Mail();
        $email->setFrom($campaign->getFromEmail(), $campaign->getFromName());
        $email->setSubject($campaign->getSubject());
        $email->addTo($message->getRecipientEmail(), $message->getRecipientName() ?? 'Valued Customer');

        $fullName = $subscriber->getFirstName() . ' ' . $subscriber->getLastName();
        $email->addSubstitution("{{ name }}", $fullName);
        $email->addSubstitution("{{ email }}", $subscriber->getEmail());
        
        if ($text) {
            $email->addContent("text/plain", $text);
        }

        if ($html) {
            $email->addContent("text/html", $html);
        }

        $sendgrid = new SendGrid($this->sendgridApiKey);

        try {
            $response = $sendgrid->send($email);

            $this->logger->info("Email sent", [
                'status' => $response->statusCode(),
                'recipient' => $message->getRecipientEmail(),
            ]);

            if ($response->statusCode() >= 200 && $response->statusCode() < 300) {
                $delivery->setStatus('success');
            } else {
                $delivery->setStatus('failed');
                $delivery->setErrorMessage($response->body());
            }

            $headers = $response->headers();
            if (isset($headers['X-Message-Id'][0])) {
                $delivery->setMessageId($headers['X-Message-Id'][0]);
            }
            
            $delivery->setSentAt(new \DateTimeImmutable());
        } catch (\Exception $e) {
            $this->logger->error("SendGrid error", [
                'recipient' => $message->getRecipientEmail(),
                'error' => $e->getMessage(),
            ]);
            
            $delivery->setStatus('failed');
            $delivery->setErrorMessage($e->getMessage());
        }

        $this->em->persist($delivery);
        $this->em->flush();
    }
}
