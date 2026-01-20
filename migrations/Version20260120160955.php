<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260120160955 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE professor (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, department VARCHAR(255) DEFAULT NULL, first_name VARCHAR(100) NOT NULL, last_name VARCHAR(100) NOT NULL, phone VARCHAR(20) DEFAULT NULL, contact_email VARCHAR(180) DEFAULT NULL, notes LONGTEXT DEFAULT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', created_by VARCHAR(180) DEFAULT NULL, updated_by VARCHAR(180) DEFAULT NULL, UNIQUE INDEX UNIQ_790DD7E3A76ED395 (user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE professor_file (professor_id INT NOT NULL, file_id INT NOT NULL, INDEX IDX_F3682BC87D2D84D5 (professor_id), INDEX IDX_F3682BC893CB796C (file_id), PRIMARY KEY(professor_id, file_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE professor ADD CONSTRAINT FK_790DD7E3A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE professor_file ADD CONSTRAINT FK_F3682BC87D2D84D5 FOREIGN KEY (professor_id) REFERENCES professor (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE professor_file ADD CONSTRAINT FK_F3682BC893CB796C FOREIGN KEY (file_id) REFERENCES file (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE professor DROP FOREIGN KEY FK_790DD7E3A76ED395');
        $this->addSql('ALTER TABLE professor_file DROP FOREIGN KEY FK_F3682BC87D2D84D5');
        $this->addSql('ALTER TABLE professor_file DROP FOREIGN KEY FK_F3682BC893CB796C');
        $this->addSql('DROP TABLE professor');
        $this->addSql('DROP TABLE professor_file');
    }
}
