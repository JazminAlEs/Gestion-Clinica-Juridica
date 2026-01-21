<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260121205504 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE legal_case_file (legal_case_id INT NOT NULL, file_id INT NOT NULL, INDEX IDX_E14ED3F282B4A9B (legal_case_id), INDEX IDX_E14ED3F293CB796C (file_id), PRIMARY KEY(legal_case_id, file_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE legal_case_file ADD CONSTRAINT FK_E14ED3F282B4A9B FOREIGN KEY (legal_case_id) REFERENCES legal_case (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE legal_case_file ADD CONSTRAINT FK_E14ED3F293CB796C FOREIGN KEY (file_id) REFERENCES file (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE legal_case ADD organization_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE legal_case ADD CONSTRAINT FK_557377B332C8A3DE FOREIGN KEY (organization_id) REFERENCES organization (id)');
        $this->addSql('CREATE INDEX IDX_557377B332C8A3DE ON legal_case (organization_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE legal_case_file DROP FOREIGN KEY FK_E14ED3F282B4A9B');
        $this->addSql('ALTER TABLE legal_case_file DROP FOREIGN KEY FK_E14ED3F293CB796C');
        $this->addSql('DROP TABLE legal_case_file');
        $this->addSql('ALTER TABLE legal_case DROP FOREIGN KEY FK_557377B332C8A3DE');
        $this->addSql('DROP INDEX IDX_557377B332C8A3DE ON legal_case');
        $this->addSql('ALTER TABLE legal_case DROP organization_id');
    }
}
