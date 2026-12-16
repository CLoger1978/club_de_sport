<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261216150000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Rename coach terminology and add scheduled training sessions.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql("UPDATE user SET roles = JSON_REPLACE(roles, JSON_UNQUOTE(JSON_SEARCH(roles, 'one', 'ROLE_ANIMATEUR')), 'ROLE_ENTRAINEUR') WHERE JSON_SEARCH(roles, 'one', 'ROLE_ANIMATEUR') IS NOT NULL");
        $this->addSql('ALTER TABLE objectif RENAME COLUMN commentaire_animateur TO commentaire_entraineur');
        $this->addSql('CREATE TABLE entrainement (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(255) NOT NULL, date_heure DATETIME NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE entrainement_nageur (entrainement_id INT NOT NULL, nageur_id INT NOT NULL, INDEX IDX_F4927B6EA15E8FD (entrainement_id), INDEX IDX_F4927B6E11C519B5 (nageur_id), PRIMARY KEY(entrainement_id, nageur_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE entrainement_entraineur (entrainement_id INT NOT NULL, entraineur_id INT NOT NULL, INDEX IDX_DA7B54E8A15E8FD (entrainement_id), INDEX IDX_DA7B54E8F8478A1 (entraineur_id), PRIMARY KEY(entrainement_id, entraineur_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE entrainement_nageur ADD CONSTRAINT FK_ENTRAINEMENT_NAGEUR_ENTRAINEMENT FOREIGN KEY (entrainement_id) REFERENCES entrainement (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE entrainement_nageur ADD CONSTRAINT FK_ENTRAINEMENT_NAGEUR_USER FOREIGN KEY (nageur_id) REFERENCES user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE entrainement_entraineur ADD CONSTRAINT FK_ENTRAINEMENT_ENTRAINEUR_ENTRAINEMENT FOREIGN KEY (entrainement_id) REFERENCES entrainement (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE entrainement_entraineur ADD CONSTRAINT FK_ENTRAINEMENT_ENTRAINEUR_USER FOREIGN KEY (entraineur_id) REFERENCES user (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE entrainement_nageur DROP FOREIGN KEY FK_ENTRAINEMENT_NAGEUR_ENTRAINEMENT');
        $this->addSql('ALTER TABLE entrainement_nageur DROP FOREIGN KEY FK_ENTRAINEMENT_NAGEUR_USER');
        $this->addSql('ALTER TABLE entrainement_entraineur DROP FOREIGN KEY FK_ENTRAINEMENT_ENTRAINEUR_ENTRAINEMENT');
        $this->addSql('ALTER TABLE entrainement_entraineur DROP FOREIGN KEY FK_ENTRAINEMENT_ENTRAINEUR_USER');
        $this->addSql('DROP TABLE entrainement_nageur');
        $this->addSql('DROP TABLE entrainement_entraineur');
        $this->addSql('DROP TABLE entrainement');
        $this->addSql('ALTER TABLE objectif RENAME COLUMN commentaire_entraineur TO commentaire_animateur');
        $this->addSql("UPDATE user SET roles = JSON_REPLACE(roles, JSON_UNQUOTE(JSON_SEARCH(roles, 'one', 'ROLE_ENTRAINEUR')), 'ROLE_ANIMATEUR') WHERE JSON_SEARCH(roles, 'one', 'ROLE_ENTRAINEUR') IS NOT NULL");
    }
}
