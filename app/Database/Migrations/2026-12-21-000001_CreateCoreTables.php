<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCoreTables extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists('users')) {
            $this->forge->addField([
                'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'nama'       => ['type' => 'VARCHAR', 'constraint' => 100],
                'email'      => ['type' => 'VARCHAR', 'constraint' => 150, 'unique' => true],
                'password'   => ['type' => 'VARCHAR', 'constraint' => 255],
                'role'       => ['type' => 'ENUM', 'constraint' => ['user', 'admin'], 'default' => 'user'],
                'bio'        => ['type' => 'TEXT', 'null' => true],
                'foto'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable('users', true);
        }

        if (! $this->db->tableExists('games')) {
            $this->forge->addField([
                'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'judul'        => ['type' => 'VARCHAR', 'constraint' => 150],
                'genre'        => ['type' => 'VARCHAR', 'constraint' => 80],
                'platform'     => ['type' => 'VARCHAR', 'constraint' => 80],
                'tahun_rilis'  => ['type' => 'SMALLINT', 'unsigned' => true, 'null' => true],
                'deskripsi'    => ['type' => 'TEXT', 'null' => true],
                'cover'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'created_at'   => ['type' => 'DATETIME', 'null' => true],
                'updated_at'   => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable('games', true);
        }

        if (! $this->db->tableExists('backlog')) {
            $this->forge->addField([
                'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'user_id'    => ['type' => 'INT', 'unsigned' => true],
                'game_id'    => ['type' => 'INT', 'unsigned' => true],
                'status'     => ['type' => 'ENUM', 'constraint' => ['backlog', 'playing', 'completed', 'dropped'], 'default' => 'backlog'],
                'prioritas'  => ['type' => 'TINYINT', 'unsigned' => true, 'default' => 3],
                'rating'     => ['type' => 'TINYINT', 'unsigned' => true, 'null' => true],
                'catatan'    => ['type' => 'TEXT', 'null' => true],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['user_id', 'game_id']);
            $this->forge->createTable('backlog', true);
        }

        if (! $this->db->tableExists('galeri')) {
            $this->forge->addField([
                'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'user_id'    => ['type' => 'INT', 'unsigned' => true],
                'game_id'    => ['type' => 'INT', 'unsigned' => true, 'null' => true],
                'judul'      => ['type' => 'VARCHAR', 'constraint' => 150],
                'gambar'     => ['type' => 'VARCHAR', 'constraint' => 255],
                'deskripsi'  => ['type' => 'TEXT', 'null' => true],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable('galeri', true);
        }

        if (! $this->db->tableExists('artikel')) {
            $this->forge->addField([
                'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'user_id'    => ['type' => 'INT', 'unsigned' => true],
                'judul'      => ['type' => 'VARCHAR', 'constraint' => 200],
                'isi'        => ['type' => 'TEXT'],
                'gambar'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable('artikel', true);
        }

        if (! $this->db->tableExists('komentar')) {
            $this->forge->addField([
                'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'artikel_id' => ['type' => 'INT', 'unsigned' => true],
                'user_id'    => ['type' => 'INT', 'unsigned' => true],
                'isi'        => ['type' => 'TEXT'],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable('komentar', true);
        }

        if (! $this->db->tableExists('kontak')) {
            $this->forge->addField([
                'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'nama'       => ['type' => 'VARCHAR', 'constraint' => 100],
                'email'      => ['type' => 'VARCHAR', 'constraint' => 150],
                'pesan'      => ['type' => 'TEXT'],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable('kontak', true);
        }

        if (! $this->db->tableExists('follows')) {
            $this->forge->addField([
                'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'follower_id'  => ['type' => 'INT', 'unsigned' => true],
                'following_id' => ['type' => 'INT', 'unsigned' => true],
                'created_at'   => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['follower_id', 'following_id']);
            $this->forge->createTable('follows', true);
        }
    }

    public function down()
    {
        foreach (['follows', 'kontak', 'komentar', 'artikel', 'galeri', 'backlog', 'games', 'users'] as $table) {
            $this->forge->dropTable($table, true);
        }
    }
}
