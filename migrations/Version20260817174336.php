<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260817174336 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE exercice_reference (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, pr_champion INT DEFAULT NULL, id_muscle_reference_id INT NOT NULL, id_champion_id INT DEFAULT NULL, INDEX IDX_C6CA20586AFF14B (id_muscle_reference_id), INDEX IDX_C6CA205E26D1A1C (id_champion_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE muscle_reference (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE muscle_seance (id INT AUTO_INCREMENT NOT NULL, ordre INT NOT NULL, id_seance_id INT NOT NULL, INDEX IDX_3E2C985B634CC6B3 (id_seance_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE seance (id INT AUTO_INCREMENT NOT NULL, date DATETIME NOT NULL, heure_debut TIME NOT NULL, heure_fin TIME NOT NULL, xp_gagnee INT NOT NULL, id_user_id INT NOT NULL, INDEX IDX_DF7DFD0E79F37AE5 (id_user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, username VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, nom VARCHAR(255) NOT NULL, prenom VARCHAR(255) NOT NULL, date_naissance DATETIME NOT NULL, xp INT NOT NULL, date_inscription DATETIME NOT NULL, poids INT DEFAULT NULL, taille INT DEFAULT NULL, visible TINYINT(1) NOT NULL, banni TINYINT(1) NOT NULL, UNIQUE INDEX UNIQ_IDENTIFIER_USERNAME (username), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE exercice_reference ADD CONSTRAINT FK_C6CA20586AFF14B FOREIGN KEY (id_muscle_reference_id) REFERENCES muscle_reference (id)');
        $this->addSql('ALTER TABLE exercice_reference ADD CONSTRAINT FK_C6CA205E26D1A1C FOREIGN KEY (id_champion_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE muscle_seance ADD CONSTRAINT FK_3E2C985B634CC6B3 FOREIGN KEY (id_seance_id) REFERENCES seance (id)');
        $this->addSql('ALTER TABLE seance ADD CONSTRAINT FK_DF7DFD0E79F37AE5 FOREIGN KEY (id_user_id) REFERENCES user (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE exercice_reference DROP FOREIGN KEY FK_C6CA20586AFF14B');
        $this->addSql('ALTER TABLE exercice_reference DROP FOREIGN KEY FK_C6CA205E26D1A1C');
        $this->addSql('ALTER TABLE muscle_seance DROP FOREIGN KEY FK_3E2C985B634CC6B3');
        $this->addSql('ALTER TABLE seance DROP FOREIGN KEY FK_DF7DFD0E79F37AE5');
        $this->addSql('DROP TABLE exercice_reference');
        $this->addSql('DROP TABLE muscle_reference');
        $this->addSql('DROP TABLE muscle_seance');
        $this->addSql('DROP TABLE seance');
        $this->addSql('DROP TABLE user');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
