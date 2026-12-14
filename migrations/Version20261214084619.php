<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261214084619 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Rename teams and athlete team assignments to groups.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('RENAME TABLE team TO groupe');
        $this->addSql('ALTER TABLE user DROP FOREIGN KEY `FK_8D93D6496D861B89`');
        $this->addSql('DROP INDEX IDX_8D93D6496D861B89 ON user');
        $this->addSql('ALTER TABLE user CHANGE equipe_id groupe_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE groupe RENAME INDEX uniq_c4e0a61f6c6e55b5 TO UNIQ_4B98C216C6E55B5');
        $this->addSql(<<<'SQL'
            ALTER TABLE
              user
            ADD
              CONSTRAINT FK_8D93D6497A45358C FOREIGN KEY (groupe_id) REFERENCES groupe (id)
        SQL);
        $this->addSql('CREATE INDEX IDX_8D93D6497A45358C ON user (groupe_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE user DROP FOREIGN KEY FK_8D93D6497A45358C');
        $this->addSql('DROP INDEX IDX_8D93D6497A45358C ON user');
        $this->addSql('ALTER TABLE user CHANGE groupe_id equipe_id INT DEFAULT NULL');
        $this->addSql(<<<'SQL'
            ALTER TABLE
              user
            ADD
              CONSTRAINT `FK_8D93D6496D861B89` FOREIGN KEY (equipe_id) REFERENCES team (id) ON
            UPDATE
              NO ACTION ON DELETE NO ACTION
        SQL);
        $this->addSql('CREATE INDEX IDX_8D93D6496D861B89 ON user (equipe_id)');
        $this->addSql('RENAME TABLE groupe TO team');
    }
}
