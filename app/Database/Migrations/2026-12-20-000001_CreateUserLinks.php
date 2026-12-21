<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUserLinks extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('user_links')) {
            return;
        }

        // Cocokkan tipe unsigned kolom user_id dengan users.id agar foreign key selalu valid
        $col      = $this->db->query("SHOW COLUMNS FROM `users` LIKE 'id'")->getRowArray();
        $unsigned = $col && stripos((string) ($col['Type'] ?? ''), 'unsigned') !== false;

        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 10,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'user_id' => [
                'type'       => 'INT',
                'constraint' => $unsigned ? 10 : 11,
                'unsigned'   => $unsigned,
            ],
            'kategori' => [
                'type'       => 'ENUM',
                'constraint' => ['platform', 'medsos'],
                'default'    => 'platform',
            ],
            'nama_platform' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'label' => [
                'type'       => 'VARCHAR',
                'constraint' => 80,
                'null'       => true,
            ],
            'url' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('user_id');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE', 'fk_user_links_user');
        $this->forge->createTable('user_links', true);
    }

    public function down()
    {
        $this->forge->dropTable('user_links', true);
    }
}
