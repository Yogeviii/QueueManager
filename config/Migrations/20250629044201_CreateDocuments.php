<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateDocuments extends BaseMigration
{
    /**
     * Change Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/migrations/4/en/migrations.html#the-change-method
     * @return void
     */
    public function change(): void
    {
        $table = $this->table('documents');
        $table->addColumn('name', 'string', ['limit' => 100, 'null' => true])
              ->addColumn('data', 'json', ['null' => false])  // JSON column for MongoDB-like documents
              ->addColumn('tags', 'json', ['null' => true])   // JSON array for tags
              ->addColumn('created', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
              ->addColumn('modified', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
              ->addIndex(['name'])
              ->create();
    }
}
