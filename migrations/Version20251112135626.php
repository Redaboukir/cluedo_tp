<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251112135626 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE deplacement ADD personnage_id INT NOT NULL, ADD piece_id INT NOT NULL, DROP personnage, DROP piece, CHANGE date date DATE NOT NULL, CHANGE heure_arrivee heure_arrivee TIME NOT NULL, CHANGE heure_depart heure_depart TIME NOT NULL');
        $this->addSql('ALTER TABLE deplacement ADD CONSTRAINT FK_1296FAC25E315342 FOREIGN KEY (personnage_id) REFERENCES personnage (id)');
        $this->addSql('ALTER TABLE deplacement ADD CONSTRAINT FK_1296FAC2C40FCFA8 FOREIGN KEY (piece_id) REFERENCES piece (id)');
        $this->addSql('CREATE INDEX IDX_1296FAC25E315342 ON deplacement (personnage_id)');
        $this->addSql('CREATE INDEX IDX_1296FAC2C40FCFA8 ON deplacement (piece_id)');
        $this->addSql('ALTER TABLE joueur ADD nom VARCHAR(255) NOT NULL, ADD prenom VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE joueur_partie ADD joueur_id INT NOT NULL, ADD personnage_id INT DEFAULT NULL, ADD partie_id INT NOT NULL, DROP joueur, DROP personnage, DROP partie, CHANGE role role VARCHAR(20) NOT NULL');
        $this->addSql('ALTER TABLE joueur_partie ADD CONSTRAINT FK_EC200FB1A9E2D76C FOREIGN KEY (joueur_id) REFERENCES joueur (id)');
        $this->addSql('ALTER TABLE joueur_partie ADD CONSTRAINT FK_EC200FB15E315342 FOREIGN KEY (personnage_id) REFERENCES personnage (id)');
        $this->addSql('ALTER TABLE joueur_partie ADD CONSTRAINT FK_EC200FB1E075F7A4 FOREIGN KEY (partie_id) REFERENCES partie (id)');
        $this->addSql('CREATE INDEX IDX_EC200FB1A9E2D76C ON joueur_partie (joueur_id)');
        $this->addSql('CREATE INDEX IDX_EC200FB15E315342 ON joueur_partie (personnage_id)');
        $this->addSql('CREATE INDEX IDX_EC200FB1E075F7A4 ON joueur_partie (partie_id)');
        $this->addSql('ALTER TABLE objet ADD piece_id INT NOT NULL, DROP piece, CHANGE description description LONGTEXT NOT NULL');
        $this->addSql('ALTER TABLE objet ADD CONSTRAINT FK_46CD4C38C40FCFA8 FOREIGN KEY (piece_id) REFERENCES piece (id)');
        $this->addSql('CREATE INDEX IDX_46CD4C38C40FCFA8 ON objet (piece_id)');
        $this->addSql('ALTER TABLE partie CHANGE date_partie date_partie DATETIME NOT NULL');
        $this->addSql('ALTER TABLE personnage CHANGE description description LONGTEXT NOT NULL');
        $this->addSql('ALTER TABLE piece CHANGE description description LONGTEXT NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE deplacement DROP FOREIGN KEY FK_1296FAC25E315342');
        $this->addSql('ALTER TABLE deplacement DROP FOREIGN KEY FK_1296FAC2C40FCFA8');
        $this->addSql('DROP INDEX IDX_1296FAC25E315342 ON deplacement');
        $this->addSql('DROP INDEX IDX_1296FAC2C40FCFA8 ON deplacement');
        $this->addSql('ALTER TABLE deplacement ADD personnage VARCHAR(255) NOT NULL, ADD piece VARCHAR(255) NOT NULL, DROP personnage_id, DROP piece_id, CHANGE date date VARCHAR(255) NOT NULL, CHANGE heure_arrivee heure_arrivee VARCHAR(255) NOT NULL, CHANGE heure_depart heure_depart VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE joueur DROP nom, DROP prenom');
        $this->addSql('ALTER TABLE joueur_partie DROP FOREIGN KEY FK_EC200FB1A9E2D76C');
        $this->addSql('ALTER TABLE joueur_partie DROP FOREIGN KEY FK_EC200FB15E315342');
        $this->addSql('ALTER TABLE joueur_partie DROP FOREIGN KEY FK_EC200FB1E075F7A4');
        $this->addSql('DROP INDEX IDX_EC200FB1A9E2D76C ON joueur_partie');
        $this->addSql('DROP INDEX IDX_EC200FB15E315342 ON joueur_partie');
        $this->addSql('DROP INDEX IDX_EC200FB1E075F7A4 ON joueur_partie');
        $this->addSql('ALTER TABLE joueur_partie ADD joueur VARCHAR(255) NOT NULL, ADD personnage VARCHAR(255) NOT NULL, ADD partie VARCHAR(255) NOT NULL, DROP joueur_id, DROP personnage_id, DROP partie_id, CHANGE role role VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE objet DROP FOREIGN KEY FK_46CD4C38C40FCFA8');
        $this->addSql('DROP INDEX IDX_46CD4C38C40FCFA8 ON objet');
        $this->addSql('ALTER TABLE objet ADD piece VARCHAR(255) NOT NULL, DROP piece_id, CHANGE description description VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE partie CHANGE date_partie date_partie VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE personnage CHANGE description description VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE piece CHANGE description description VARCHAR(255) NOT NULL');
    }
}
