<?php

namespace App\Command;

use App\Service\CampaignService;
use App\Repository\CampaignRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:send-scheduled-campaigns',
    description: 'Send scheduled email campaigns',
)]
class SendScheduledCampaignsCommand extends Command
{
    private CampaignRepository $campaignRepo;

    public function __construct(
        CampaignRepository $campaignRepo,
        private CampaignService $campaignService,
        private EntityManagerInterface $entityManager
    ) {
        parent::__construct();
        $this->campaignRepo = $campaignRepo;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $now = new \DateTimeImmutable();
        $campaigns = $this->campaignRepo->findDueCampaigns($now);

        if (!$campaigns) {
            $output->writeln('<comment>No scheduled campaigns to send.</comment>');
            return Command::SUCCESS;
        }

        foreach ($campaigns as $campaign) {
            $output->writeln(sprintf('Sending campaign "%s" (ID: %d)...', $campaign->getSubject(), $campaign->getId()));

            try {
                $this->campaignService->sendCampaign($campaign, null, $this->entityManager);
                $output->writeln('<info>Sent successfully.</info>');
            } catch (\Throwable $e) {
                $output->writeln('<error>Failed: ' . $e->getMessage() . '</error>');
                $campaign->setStatus('failed');
                $this->entityManager->persist($campaign);
                $this->entityManager->flush();
            }
        }

        return Command::SUCCESS;
    }
}
