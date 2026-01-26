<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260126212350 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE generated_reports (id INT AUTO_INCREMENT NOT NULL, legal_case_id INT DEFAULT NULL, title VARCHAR(255) NOT NULL, filename VARCHAR(500) NOT NULL, report_type VARCHAR(255) NOT NULL, file_size INT DEFAULT NULL, notes LONGTEXT DEFAULT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', created_by VARCHAR(180) DEFAULT NULL, updated_by VARCHAR(180) DEFAULT NULL, INDEX IDX_8F2378AF82B4A9B (legal_case_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE generated_reports ADD CONSTRAINT FK_8F2378AF82B4A9B FOREIGN KEY (legal_case_id) REFERENCES legal_case (id) ON DELETE SET NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE generated_reports DROP FOREIGN KEY FK_8F2378AF82B4A9B');
        $this->addSql('DROP TABLE generated_reports');
    }
}
