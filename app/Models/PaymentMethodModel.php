<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentMethodModel extends Model
{
    protected $table            = 'payment_methods';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'payment_code', 
        'payment_name', 
        'payment_icon', 
        'is_active'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $validationRules      = [
        'payment_code' => 'required|is_unique[payment_methods.payment_code,id,{id}]',
        'payment_name' => 'required|min_length[2]|max_length[100]',
    ];
    protected $validationMessages   = [
        'payment_code' => [
            'required' => 'Kode pembayaran harus diisi',
            'is_unique' => 'Kode pembayaran sudah ada'
        ],
        'payment_name' => [
            'required' => 'Nama pembayaran harus diisi',
            'min_length' => 'Nama pembayaran minimal 2 karakter',
            'max_length' => 'Nama pembayaran maksimal 100 karakter'
        ]
    ];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    public function getActivePaymentMethods()
    {
        return $this->where('is_active', 1)->findAll();
    }

    public function findByCode($paymentCode)
    {
        return $this->where('payment_code', $paymentCode)->first();
    }

    public function getPaginatedPaymentMethods($perPage = 10)
    {
        return $this->paginate($perPage);
    }
}