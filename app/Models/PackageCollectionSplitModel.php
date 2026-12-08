<?php

namespace App\Models;

use CodeIgniter\Model;

class PackageCollectionSplitModel extends Model
{
    protected $table         = 'package_collection_splits';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'package_id',
        'tracking_header_id',
        'tracking_detail_id',
        'account_id',
        'monto',
        'user_id',
        'created_at',
    ];

    /** Divisiones de un tracking agrupadas por tracking_detail_id: [detail_id => [filas]]. */
    public function porTracking(int $trackingId): array
    {
        if (!$this->db->tableExists($this->table)) return [];

        $filas = $this->select('package_collection_splits.*, accounts.name AS cuenta_nombre')
            ->join('accounts', 'accounts.id = package_collection_splits.account_id', 'left')
            ->where('package_collection_splits.tracking_header_id', $trackingId)
            ->orderBy('package_collection_splits.monto', 'DESC')
            ->findAll();

        $porDetalle = [];
        foreach ($filas as $f) $porDetalle[(int) $f['tracking_detail_id']][] = $f;
        return $porDetalle;
    }

    public function porPaquete(int $packageId): array
    {
        // La ficha del paquete no debe caerse si los archivos se suben antes de correr la migración.
        if (!$this->db->tableExists($this->table)) return [];

        return $this->select('package_collection_splits.*, accounts.name AS cuenta_nombre, users.user_name AS usuario_nombre')
            ->join('accounts', 'accounts.id = package_collection_splits.account_id', 'left')
            ->join('users', 'users.id = package_collection_splits.user_id', 'left')
            ->where('package_collection_splits.package_id', $packageId)
            ->orderBy('package_collection_splits.id', 'ASC')
            ->findAll();
    }
}
