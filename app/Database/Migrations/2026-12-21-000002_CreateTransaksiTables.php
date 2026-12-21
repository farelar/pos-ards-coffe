<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTransaksiTables extends Migration
{
    public function up()
    {
        // 1. Tabel Header Transaksi Penjualan
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'no_nota' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'unique'     => true,
            ],
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'nama_kasir' => [
                'type'       => 'VARCHAR',
                'constraint' => 120,
            ],
            'total_bayar' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'uang_tunai' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'kembalian' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('transaksi', true);

        // 2. Tabel Detail Item Transaksi
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'transaksi_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'produk_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'nama_produk' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'harga_satuan' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'qty' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 1,
            ],
            'subtotal' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('transaksi_detail', true);
    }

    public function down()
    {
        $this->forge->dropTable('transaksi_detail', true);
        $this->forge->dropTable('transaksi', true);
    }
}