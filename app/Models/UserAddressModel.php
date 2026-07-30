<?php

namespace App\Models;

use CodeIgniter\Model;

class UserAddressModel extends Model
{
    protected $table            = 'user_addresses';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'user_id',
        'label_alamat',
        'nama_penerima',
        'telepon',
        'alamat_lengkap',
        'kota',
        'provinsi',
        'kode_pos',
        'is_primary',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Mengambil alamat utama milik user tertentu
    public function getPrimaryAddress($userId)
    {
        return $this->where('user_id', $userId)
            ->where('is_primary', 1)
            ->first();
    }
}