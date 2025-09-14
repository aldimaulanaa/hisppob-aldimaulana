<?php

namespace App\Models;

use CodeIgniter\Model;

class BannerModel extends Model
{
    protected $table            = 'banners';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'banner_name', 
        'banner_image', 
        'description', 
        'is_active'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $validationRules      = [
        'banner_name' => 'required|min_length[2]|max_length[100]',
        'banner_image' => 'required',
    ];
    protected $validationMessages   = [
        'banner_name' => [
            'required' => 'Nama banner harus diisi',
            'min_length' => 'Nama banner minimal 2 karakter',
            'max_length' => 'Nama banner maksimal 100 karakter'
        ],
        'banner_image' => [
            'required' => 'Gambar banner harus diisi'
        ]
    ];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    public function getActiveBanners()
    {
        return $this->where('is_active', 1)
        ->orderBy('created_at', 'DESC')
        ->findAll();
    }

    public function getPaginatedBanners($perPage = 10)
    {
        return $this->orderBy('created_at', 'DESC')->paginate($perPage);
    }
}