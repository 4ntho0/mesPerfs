<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260817185252 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE exercice_seance (id INT AUTO_INCREMENT NOT NULL, ordre INT NOT NULL, xp_gagnee INT NOT NULL, id_exercice_reference_id INT NOT NULL, id_muscle_seance_id INT NOT NULL, INDEX IDX_6F22A14690863CF (id_exercice_reference_id), INDEX IDX_6F22A146E623D7F (id_muscle_seance_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE serie (id INT AUTO_INCREMENT NOT NULL, ordre INT NOT NULL, repetition INT NOT NULL, poids DOUBLE PRECISION NOT NULL, id_exercice_id INT NOT NULL, INDEX IDX_AA3A933491C6CF6F (id_exercice_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE exercice_seance ADD CONSTRAINT FK_6F22A14690863CF FOREIGN KEY (id_exercice_reference_id) REFERENCES exercice_reference (id)');
        $this->addSql('ALTER TABLE exercice_seance ADD CONSTRAINT FK_6F22A146E623D7F FOREIGN KEY (id_muscle_seance_id) REFERENCES muscle_seance (id)');
        $this->addSql('ALTER TABLE serie ADD CONSTRAINT FK_AA3A933491C6CF6F FOREIGN KEY (id_exercice_id) REFERENCES exercice_seance (id)');
        $this->addSql('ALTER TABLE exercice_reference ADD CONSTRAINT FK_C6CA20586AFF14B FOREIGN KEY (id_muscle_reference_id) REFERENCES muscle_reference (id)');
        $this->addSql('ALTER TABLE exercice_reference ADD CONSTRAINT FK_C6CA205E26D1A1C FOREIGN KEY (id_champion_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE muscle_seance ADD id_muscle_reference_id INT NOT NULL');
        $this->addSql('ALTER TABLE muscle_seance ADD CONSTRAINT FK_3E2C985B634CC6B3 FOREIGN KEY (id_seance_id) REFERENCES seance (id)');
        $this->addSql('ALTER TABLE muscle_seance ADD CONSTRAINT FK_3E2C985B86AFF14B FOREIGN KEY (id_muscle_reference_id) REFERENCES muscle_reference (id)');
        $this->addSql('CREATE INDEX IDX_3E2C985B86AFF14B ON muscle_seance (id_muscle_reference_id)');
        $this->addSql('ALTER TABLE seance ADD CONSTRAINT FK_DF7DFD0E79F37AE5 FOREIGN KEY (id_user_id) REFERENCES user (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE exercice_seance DROP FOREIGN KEY FK_6F22A14690863CF');
        $this->addSql('ALTER TABLE exercice_seance DROP FOREIGN KEY FK_6F22A146E623D7F');
        $this->addSql('ALTER TABLE serie DROP FOREIGN KEY FK_AA3A933491C6CF6F');
        $this->addSql('DROP TABLE exercice_seance');
        $this->addSql('DROP TABLE serie');
        $this->addSql('ALTER TABLE seance DROP FOREIGN KEY FK_DF7DFD0E79F37AE5');
        $this->addSql('ALTER TABLE exercice_reference DROP FOREIGN KEY FK_C6CA20586AFF14B');
        $this->addSql('ALTER TABLE exercice_reference DROP FOREIGN KEY FK_C6CA205E26D1A1C');
        $this->addSql('ALTER TABLE muscle_seance DROP FOREIGN KEY FK_3E2C985B634CC6B3');
        $this->addSql('ALTER TABLE muscle_seance DROP FOREIGN KEY FK_3E2C985B86AFF14B');
        $this->addSql('DROP INDEX IDX_3E2C985B86AFF14B ON muscle_seance');
        $this->addSql('ALTER TABLE muscle_seance DROP id_muscle_reference_id');
    }
}
