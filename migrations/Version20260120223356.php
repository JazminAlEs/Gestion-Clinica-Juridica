<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260120223356 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE legal_case (id INT AUTO_INCREMENT NOT NULL, assigned_student_id INT DEFAULT NULL, assigned_professor_id INT DEFAULT NULL, type_id INT DEFAULT NULL, status_id INT DEFAULT NULL, title VARCHAR(255) NOT NULL, description VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', created_by VARCHAR(180) DEFAULT NULL, updated_by VARCHAR(180) DEFAULT NULL, INDEX IDX_557377B3F3352C6B (assigned_student_id), INDEX IDX_557377B39FB2C421 (assigned_professor_id), INDEX IDX_557377B3C54C8C93 (type_id), INDEX IDX_557377B36BF700BD (status_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE legal_case ADD CONSTRAINT FK_557377B3F3352C6B FOREIGN KEY (assigned_student_id) REFERENCES student (id)');
        $this->addSql('ALTER TABLE legal_case ADD CONSTRAINT FK_557377B39FB2C421 FOREIGN KEY (assigned_professor_id) REFERENCES professor (id)');
        $this->addSql('ALTER TABLE legal_case ADD CONSTRAINT FK_557377B3C54C8C93 FOREIGN KEY (type_id) REFERENCES case_type (id)');
        $this->addSql('ALTER TABLE legal_case ADD CONSTRAINT FK_557377B36BF700BD FOREIGN KEY (status_id) REFERENCES case_status (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE legal_case DROP FOREIGN KEY FK_557377B3F3352C6B');
        $this->addSql('ALTER TABLE legal_case DROP FOREIGN KEY FK_557377B39FB2C421');
        $this->addSql('ALTER TABLE legal_case DROP FOREIGN KEY FK_557377B3C54C8C93');
        $this->addSql('ALTER TABLE legal_case DROP FOREIGN KEY FK_557377B36BF700BD');
        $this->addSql('DROP TABLE legal_case');
    }
}
