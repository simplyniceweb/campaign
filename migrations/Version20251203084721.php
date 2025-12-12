<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251203084721 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE subscriber ADD unsubscribe_token VARCHAR(255) NOT NULL, DROP status, DROP subscribed_at, DROP token');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE subscriber ADD subscribed_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD token VARCHAR(255) NOT NULL, CHANGE unsubscribe_token status VARCHAR(255) NOT NULL');
    }
}
