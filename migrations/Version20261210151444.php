<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261210151444 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add swimming sport, athlete numbers, and teams.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql("CREATE TABLE team (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_C4E0A61F6C6E55B5 (nom), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4");
        $this->addSql("ALTER TABLE user ADD numero INT DEFAULT NULL, ADD equipe_id INT DEFAULT NULL");
        $this->addSql("ALTER TABLE user ADD CONSTRAINT FK_8D93D6496D861B89 FOREIGN KEY (equipe_id) REFERENCES team (id)");
        $this->addSql("CREATE INDEX IDX_8D93D6496D861B89 ON user (equipe_id)");
        $this->addSql("ALTER TABLE competition ADD sport VARCHAR(100) DEFAULT 'Natation' NOT NULL");
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE user DROP FOREIGN KEY FK_8D93D6496D861B89');
        $this->addSql('DROP INDEX IDX_8D93D6496D861B89 ON user');
        $this->addSql('ALTER TABLE user DROP numero, DROP equipe_id');
        $this->addSql('ALTER TABLE competition DROP sport');
        $this->addSql('DROP TABLE team');
    }
}
