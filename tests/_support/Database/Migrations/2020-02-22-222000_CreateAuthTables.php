<?php

declare(strict_types=1);

namespace Tests\Support\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Test-only migration that recreates just enough of the Shield schema so
 * the project's own models (which have FKs to `users.id`) can be exercised
 * against the SQLite in-memory test database.
 */
final class CreateAuthTables extends Migration
{
    protected $DBGroup = 'tests';

    public function up(): void
    {
        // Mirror the subset of Shield's `users` table that the app depends
        // on. We keep the table name un-prefixed so the project's own
        // migrations (which reference `users.id` in their FKs) can resolve.
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'username'       => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => ''],
            'status'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'status_message' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'active'         => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'last_active'    => ['type' => 'DATETIME', 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('username');
        $this->forge->createTable('users');

        // The identities table used by Shield's UserModel; we only need the
        // bare minimum so inserts against `users` succeed.
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'type'              => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => ''],
            'name'              => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'secret'            => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'secret2'           => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'expires'           => ['type' => 'DATETIME', 'null' => true],
            'extra'             => ['type' => 'TEXT', 'null' => true],
            'force_reset'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'last_used_at'      => ['type' => 'DATETIME', 'null' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['user_id', 'type']);
        $this->forge->addForeignKey('user_id', 'users', 'id', '', 'CASCADE');
        $this->forge->createTable('auth_identities');

        // Groups + membership for addToDefaultGroup()
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'group'        => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => ''],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', '', 'CASCADE');
        $this->forge->createTable('auth_groups_users');
    }

    public function down(): void
    {
        $this->forge->dropTable('auth_groups_users', true);
        $this->forge->dropTable('auth_identities', true);
        $this->forge->dropTable('users', true);
    }
}
