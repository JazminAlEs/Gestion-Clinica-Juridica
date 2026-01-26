<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260126145706 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE legal_case ADD beneficiary_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE legal_case ADD CONSTRAINT FK_557377B3ECCAAFA0 FOREIGN KEY (beneficiary_id) REFERENCES beneficiary (id)');
        $this->addSql('CREATE INDEX IDX_557377B3ECCAAFA0 ON legal_case (beneficiary_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE legal_case DROP FOREIGN KEY FK_557377B3ECCAAFA0');
        $this->addSql('DROP INDEX IDX_557377B3ECCAAFA0 ON legal_case');
        $this->addSql('ALTER TABLE legal_case DROP beneficiary_id');
    }
}
