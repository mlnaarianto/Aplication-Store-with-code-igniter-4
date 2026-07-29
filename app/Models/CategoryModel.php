<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table            = 'categories';
    protected $primaryKey       = 'id';

    protected $useAutoIncrement = true;

    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'parent_id', // Menghubungkan ke ID di tabel parents
        'nama',
        'slug',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Ambil sub-kategori beserta data kategori utamanya (parent) menggunakan join
     */
    public function getCategoriesWithParent()
    {
        return $this->select('categories.*, parents.nama as parent_name')
                    ->join('parents', 'parents.id = categories.parent_id')
                    ->orderBy('categories.created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Ambil sub-kategori berdasarkan parent_id tertentu
     */
    public function getByParent($parentId)
    {
        return $this->where('parent_id', $parentId)->findAll();
    }
}