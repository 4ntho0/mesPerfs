<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261127135933 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE user_badge (user_id INT NOT NULL, badge_id INT NOT NULL, INDEX IDX_1C32B345A76ED395 (user_id), INDEX IDX_1C32B345F7A2C2FC (badge_id), PRIMARY KEY(user_id, badge_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE user_badge ADD CONSTRAINT FK_1C32B345A76ED395 FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE user_badge ADD CONSTRAINT FK_1C32B345F7A2C2FC FOREIGN KEY (badge_id) REFERENCES badge (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE exercice_reference ADD CONSTRAINT FK_C6CA20586AFF14B FOREIGN KEY (id_muscle_reference_id) REFERENCES muscle_reference (id)');
        $this->addSql('ALTER TABLE exercice_reference ADD CONSTRAINT FK_C6CA205E26D1A1C FOREIGN KEY (id_champion_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE exercice_seance ADD CONSTRAINT FK_6F22A14690863CF FOREIGN KEY (id_exercice_reference_id) REFERENCES exercice_reference (id)');
        $this->addSql('ALTER TABLE exercice_seance ADD CONSTRAINT FK_6F22A146E623D7F FOREIGN KEY (id_muscle_seance_id) REFERENCES muscle_seance (id)');
        $this->addSql('ALTER TABLE muscle_seance ADD CONSTRAINT FK_3E2C985B634CC6B3 FOREIGN KEY (id_seance_id) REFERENCES seance (id)');
        $this->addSql('ALTER TABLE muscle_seance ADD CONSTRAINT FK_3E2C985B86AFF14B FOREIGN KEY (id_muscle_reference_id) REFERENCES muscle_reference (id)');
        $this->addSql('ALTER TABLE pr ADD CONSTRAINT FK_D0ED7B1979F37AE5 FOREIGN KEY (id_user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE pr ADD CONSTRAINT FK_D0ED7B19690863CF FOREIGN KEY (id_exercice_reference_id) REFERENCES exercice_reference (id)');
        $this->addSql('ALTER TABLE seance ADD CONSTRAINT FK_DF7DFD0E79F37AE5 FOREIGN KEY (id_user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE serie ADD CONSTRAINT FK_AA3A933491C6CF6F FOREIGN KEY (id_exercice_id) REFERENCES exercice_seance (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE user_badge DROP FOREIGN KEY FK_1C32B345A76ED395');
        $this->addSql('ALTER TABLE user_badge DROP FOREIGN KEY FK_1C32B345F7A2C2FC');
        $this->addSql('DROP TABLE user_badge');
        $this->addSql('ALTER TABLE exercice_seance DROP FOREIGN KEY FK_6F22A14690863CF');
        $this->addSql('ALTER TABLE exercice_seance DROP FOREIGN KEY FK_6F22A146E623D7F');
        $this->addSql('ALTER TABLE serie DROP FOREIGN KEY FK_AA3A933491C6CF6F');
        $this->addSql('ALTER TABLE muscle_seance DROP FOREIGN KEY FK_3E2C985B634CC6B3');
        $this->addSql('ALTER TABLE muscle_seance DROP FOREIGN KEY FK_3E2C985B86AFF14B');
        $this->addSql('ALTER TABLE exercice_reference DROP FOREIGN KEY FK_C6CA20586AFF14B');
        $this->addSql('ALTER TABLE exercice_reference DROP FOREIGN KEY FK_C6CA205E26D1A1C');
        $this->addSql('ALTER TABLE pr DROP FOREIGN KEY FK_D0ED7B1979F37AE5');
        $this->addSql('ALTER TABLE pr DROP FOREIGN KEY FK_D0ED7B19690863CF');
        $this->addSql('ALTER TABLE seance DROP FOREIGN KEY FK_DF7DFD0E79F37AE5');
    }
}
