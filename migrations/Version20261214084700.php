<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261214084700 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Align the groupe unique index name with Doctrine.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE groupe RENAME INDEX uniq_c4e0a61f6c6e55b5 TO UNIQ_4B98C216C6E55B5');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE groupe RENAME INDEX UNIQ_4B98C216C6E55B5 TO uniq_c4e0a61f6c6e55b5');
    }
}
