<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UserAddress extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'user_id' => [
                'type' => 'INT',
                'unsigned' => true,
            ],
            'label_alamat' => [
                'type' => 'VARCHAR',
                'constraint' => 50, // Contoh: Rumah, Kantor, Kos
            ],
            'nama_penerima' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
            ],
            'telepon' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
            ],
            'alamat_lengkap' => [
                'type' => 'TEXT',
            ],
            'kota' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            'provinsi' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            'kode_pos' => [
                'type' => 'VARCHAR',
                'constraint' => 10,
                'null' => true,
            ],
            'is_primary' => [
                'type' => 'BOOLEAN',
                'default' => false, // Menandai alamat utama
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('user_id');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        
        $this->forge->createTable('user_addresses');
    }

    public function down()
    {
        $this->forge->dropTable('user_addresses');
    }
}