<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250807100040 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE campaign ADD view_status INT NOT NULL');
        $this->addSql('ALTER TABLE client ADD view_status INT NOT NULL');
        $this->addSql('ALTER TABLE language ADD view_status INT NOT NULL');
        $this->addSql('ALTER TABLE mailing_list ADD view_status INT NOT NULL');
        $this->addSql('ALTER TABLE subscriber ADD view_status INT NOT NULL');
        $this->addSql('ALTER TABLE template ADD view_status INT NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE campaign DROP view_status');
        $this->addSql('ALTER TABLE client DROP view_status');
        $this->addSql('ALTER TABLE language DROP view_status');
        $this->addSql('ALTER TABLE subscriber DROP view_status');
        $this->addSql('ALTER TABLE template DROP view_status');
        $this->addSql('ALTER TABLE mailing_list DROP view_status');
    }
}
