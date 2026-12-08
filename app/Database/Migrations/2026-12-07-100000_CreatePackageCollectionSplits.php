<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Cobros de un paquete repartidos en varias cuentas durante la rendición
 * (ej. parte en efectivo y parte en banco). No interviene en remuneraciones.
 */
class CreatePackageCollectionSplits extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'package_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'tracking_header_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'tracking_detail_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'account_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'monto'              => ['type' => 'DECIMAL', 'constraint' => '20,2', 'default' => 0.00],
            'user_id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('package_id');
        $this->forge->addKey('tracking_header_id');
        $this->forge->createTable('package_collection_splits', true);
    }

    public function down()
    {
        $this->forge->dropTable('package_collection_splits', true);
    }
}
