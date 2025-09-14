<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table            = 'transactions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'invoice_number', 
        'user_id', 
        'service_code', 
        'service_name', 
        'transaction_type', 
        'total_amount', 
        'transaction_status'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $validationRules      = [
        'invoice_number' => 'required|is_unique[transactions.invoice_number]',
        'user_id' => 'required|numeric',
        'service_code' => 'required',
        'service_name' => 'required',
        'transaction_type' => 'required|in_list[topup,payment]',
        'total_amount' => 'required|numeric',
        'transaction_status' => 'required|in_list[pending,success,failed]'
    ];
    protected $validationMessages   = [
        'invoice_number' => [
            'required' => 'Nomor invoice harus diisi',
            'is_unique' => 'Nomor invoice sudah digunakan'
        ],
        'user_id' => [
            'required' => 'User ID harus diisi',
            'numeric' => 'User ID harus berupa angka'
        ],
        'transaction_type' => [
            'required' => 'Tipe transaksi harus diisi',
            'in_list' => 'Tipe transaksi harus topup atau payment'
        ],
        'total_amount' => [
            'required' => 'Jumlah total harus diisi',
            'numeric' => 'Jumlah total harus berupa angka'
        ],
        'transaction_status' => [
            'required' => 'Status transaksi harus diisi',
            'in_list' => 'Status transaksi harus pending, success, atau failed'
        ]
    ];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    public function generateInvoiceNumber()
    {
        return 'INV-' . date('YmdHis') . '-' . rand(1000, 9999);
    }

    public function getTransactionsByUserId($userId, $limit = 10, $offset = 0)
    {
        return $this->where('user_id', $userId)
        ->orderBy('created_at', 'DESC')
        ->findAll($limit, $offset);
    }

    public function getByInvoiceNumber($invoiceNumber)
    {
        return $this->where('invoice_number', $invoiceNumber)->first();
    }

    public function updateStatus($invoiceNumber, $status)
    {
        return $this->set('transaction_status', $status)
        ->where('invoice_number', $invoiceNumber)
        ->update();
    }

    public function getTransactionHistory($userId, $perPage = 10)
    {
        return $this->where('user_id', $userId)
        ->orderBy('created_at', 'DESC')
        ->paginate($perPage);
    }

    public function getTotalTransactionsByUser($userId)
    {
        return $this->where('user_id', $userId)->countAllResults();
    }

    public function getSuccessfulTransactionsAmount($userId)
    {
        return $this->selectSum('total_amount')
        ->where('user_id', $userId)
        ->where('transaction_status', 'success')
        ->get()
        ->getRow()->total_amount ?? 0;
    }
}