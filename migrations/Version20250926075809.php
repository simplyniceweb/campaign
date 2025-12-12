<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250926075809 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE campaign_delivery ADD subscriber_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE campaign_delivery ADD CONSTRAINT FK_5F13A6F7808B1AD FOREIGN KEY (subscriber_id) REFERENCES subscriber (id)');
        $this->addSql('CREATE INDEX IDX_5F13A6F7808B1AD ON campaign_delivery (subscriber_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE campaign_delivery DROP FOREIGN KEY FK_5F13A6F7808B1AD');
        $this->addSql('DROP INDEX IDX_5F13A6F7808B1AD ON campaign_delivery');
        $this->addSql('ALTER TABLE campaign_delivery DROP subscriber_id');
    }
}
