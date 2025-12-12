<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251126090746 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE campaign_delivery ADD bounce_reason VARCHAR(255) DEFAULT NULL, ADD bounced_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD spam_reported_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE message_id message_id VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE campaign_delivery DROP bounce_reason, DROP bounced_at, DROP spam_reported_at, CHANGE message_id message_id INT DEFAULT NULL');
    }
}
