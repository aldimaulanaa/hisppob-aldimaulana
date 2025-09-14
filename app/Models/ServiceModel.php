<?php

namespace App\Models;

use CodeIgniter\Model;

class ServiceModel extends Model
{
    protected $table            = 'services';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'service_code', 
        'service_name', 
        'service_icon', 
        'service_tariff', 
        'service_description', 
        'is_active'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $validationRules      = [
        'service_code' => 'required|is_unique[services.service_code,id,{id}]',
        'service_name' => 'required|min_length[2]|max_length[100]',
        'service_icon' => 'required',
        'service_tariff' => 'required|numeric'
    ];
    protected $validationMessages   = [
        'service_code' => [
            'required' => 'Kode layanan harus diisi',
            'is_unique' => 'Kode layanan sudah ada'
        ],
        'service_name' => [
            'required' => 'Nama layanan harus diisi',
            'min_length' => 'Nama layanan minimal 2 karakter',
            'max_length' => 'Nama layanan maksimal 100 karakter'
        ],
        'service_icon' => [
            'required' => 'Icon layanan harus diisi'
        ],
        'service_tariff' => [
            'required' => 'Tarif layanan harus diisi',
            'numeric' => 'Tarif harus berupa angka'
        ]
    ];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    public function getActiveServices()
    {
        return $this->where('is_active', 1)->findAll();
    }

    public function findByCode($serviceCode)
    {
        return $this->where('service_code', $serviceCode)->first();
    }

    public function getPaginatedServices($perPage = 10)
    {
        return $this->paginate($perPage);
    }

    public function searchServices($keyword)
    {
        return $this->like('service_name', $keyword)
        ->orLike('service_code', $keyword)
        ->where('is_active', 1)
        ->findAll();
    }
}