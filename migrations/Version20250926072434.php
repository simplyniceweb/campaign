<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250926072434 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE campaign_click (id INT AUTO_INCREMENT NOT NULL, campaign_id INT DEFAULT NULL, subscriber_id INT DEFAULT NULL, url LONGTEXT DEFAULT NULL, clicked_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_F4F3A64FF639F774 (campaign_id), INDEX IDX_F4F3A64F7808B1AD (subscriber_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE campaign_click ADD CONSTRAINT FK_F4F3A64FF639F774 FOREIGN KEY (campaign_id) REFERENCES campaign (id)');
        $this->addSql('ALTER TABLE campaign_click ADD CONSTRAINT FK_F4F3A64F7808B1AD FOREIGN KEY (subscriber_id) REFERENCES subscriber (id)');
        $this->addSql('ALTER TABLE campaign DROP error_message');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE campaign_click DROP FOREIGN KEY FK_F4F3A64FF639F774');
        $this->addSql('ALTER TABLE campaign_click DROP FOREIGN KEY FK_F4F3A64F7808B1AD');
        $this->addSql('DROP TABLE campaign_click');
        $this->addSql('ALTER TABLE campaign ADD error_message LONGTEXT NOT NULL');
    }
}
