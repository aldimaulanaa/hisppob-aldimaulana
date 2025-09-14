<?php

namespace App\Controllers;

use App\Models\TransactionModel;
use App\Models\UserModel;
use App\Models\ServiceModel;

class TransactionController extends BaseController
{
    public function index()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/login');
        }

        $user = $this->getCurrentUser();

        $data = [
            'title' => 'Riwayat Transaksi - SIMS PPOB',
            'user' => $user,
            'showNavbar' => true
        ];

        return view('transaction/index', $data);
    }

    public function getTransactionHistory()
    {
        if (!$this->isLoggedIn()) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => 401,
                'message' => 'Unauthorized. Please login first.'
            ]);
        }

        $userId = $this->session->get('user_id');
        $limit = $this->request->getGet('limit') ?? 10;
        $offset = $this->request->getGet('offset') ?? 0;
        $type = $this->request->getGet('type');
        $status = $this->request->getGet('status');

        $transactionModel = new TransactionModel();
        
        $query = $transactionModel->where('user_id', $userId);
        if (!empty($type)) {
            $query->where('transaction_type', $type);
        }

        if (!empty($status)) {
            $query->where('transaction_status', $status);
        }

        $transactions = $query->orderBy('created_at', 'DESC')
        ->findAll($limit, $offset);

        $totalQuery = $transactionModel->where('user_id', $userId);
        
        if (!empty($type)) {
            $totalQuery->where('transaction_type', $type);
        }

        if (!empty($status)) {
            $totalQuery->where('transaction_status', $status);
        }

        $totalTransactions = $totalQuery->countAllResults();

        return $this->response->setJSON([
            'status' => 200,
            'message' => 'Transaction history retrieved',
            'data' => [
                'transactions' => $transactions,
                'total' => $totalTransactions,
                'limit' => $limit,
                'offset' => $offset,
                'filters' => [
                    'type' => $type,
                    'status' => $status
                ]
            ]
        ]);
    }

    public function processPayment()
    {
        if (!$this->isLoggedIn()) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => 401,
                'message' => 'Unauthorized. Please login first.'
            ]);
        }

        $userId = $this->session->get('user_id');
        $user = $this->userModel->find($userId);

        $rules = [
            'service_code' => 'required',
            'amount' => 'required|numeric|greater_than[0]'
        ];

        $messages = [
            'service_code' => [
                'required' => 'Kode layanan harus diisi'
            ],
            'amount' => [
                'required' => 'Jumlah harus diisi',
                'numeric' => 'Jumlah harus berupa angka',
                'greater_than' => 'Jumlah harus lebih dari 0'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 422,
                'message' => 'Validation failed',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $serviceCode = $this->request->getPost('service_code');
        $amount = (float) $this->request->getPost('amount');
        if ($user['balance'] < $amount) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 400,
                'message' => 'Saldo tidak cukup'
            ]);
        }

        $serviceModel = new ServiceModel();
        $service = $serviceModel->where('service_code', $serviceCode)
        ->where('is_active', 1)
        ->first();

        if (!$service) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => 404,
                'message' => 'Layanan tidak ditemukan'
            ]);
        }

        $transactionModel = new TransactionModel();
        $invoiceNumber = $transactionModel->generateInvoiceNumber();

        try {
            $this->db->transStart();
            $transactionData = [
                'invoice_number' => $invoiceNumber,
                'user_id' => $userId,
                'service_code' => $serviceCode,
                'service_name' => $service['service_name'],
                'transaction_type' => 'payment',
                'total_amount' => $amount,
                'transaction_status' => 'pending',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $transactionId = $transactionModel->insert($transactionData);

            if (!$transactionId) {
                throw new \Exception('Failed to create transaction record');
            }

            $userModel = new UserModel();
            $newBalance = $user['balance'] - $amount;
            
            $updated = $userModel->update($userId, [
                'balance' => $newBalance,
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            if (!$updated) {
                throw new \Exception('Failed to update user balance');
            }

            $transactionModel->update($transactionId, [
                'transaction_status' => 'success',
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            $this->session->set('balance', $newBalance);
            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                throw new \Exception('Database transaction failed');
            }

            return $this->response->setJSON([
                'status' => 200,
                'message' => 'Pembayaran berhasil',
                'data' => [
                    'invoice_number' => $invoiceNumber,
                    'new_balance' => $newBalance,
                    'service_name' => $service['service_name'],
                    'amount' => $amount
                ]
            ]);

        } catch (\Exception $e) {
            $this->db->transRollback();

            return $this->response->setStatusCode(500)->setJSON([
                'status' => 500,
                'message' => 'Pembayaran gagal: ' . $e->getMessage()
            ]);
        }
    }

    public function getTransactionDetail($invoiceNumber)
    {
        if (!$this->isLoggedIn()) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => 401,
                'message' => 'Unauthorized. Please login first.'
            ]);
        }

        $userId = $this->session->get('user_id');

        $transactionModel = new TransactionModel();
        $transaction = $transactionModel->where('invoice_number', $invoiceNumber)
        ->where('user_id', $userId)
        ->first();

        if (!$transaction) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => 404,
                'message' => 'Transaksi tidak ditemukan'
            ]);
        }

        return $this->response->setJSON([
            'status' => 200,
            'message' => 'Detail transaksi',
            'data' => [
                'transaction' => $transaction
            ]
        ]);
    }

    public function getTransactionSummary()
    {
        if (!$this->isLoggedIn()) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => 401,
                'message' => 'Unauthorized. Please login first.'
            ]);
        }

        $userId = $this->session->get('user_id');
        $transactionModel = new TransactionModel();
        $totalTransactions = $transactionModel->where('user_id', $userId)->countAllResults();
        $successfulAmount = $transactionModel->selectSum('total_amount')
        ->where('user_id', $userId)
        ->where('transaction_status', 'success')
        ->get()
        ->getRow()->total_amount ?? 0;

        $topupCount = $transactionModel->where('user_id', $userId)
        ->where('transaction_type', 'topup')
        ->countAllResults();

        $paymentCount = $transactionModel->where('user_id', $userId)
        ->where('transaction_type', 'payment')
        ->countAllResults();

        return $this->response->setJSON([
            'status' => 200,
            'message' => 'Transaction summary',
            'data' => [
                'total_transactions' => $totalTransactions,
                'total_amount' => (float) $successfulAmount,
                'topup_count' => $topupCount,
                'payment_count' => $paymentCount
            ]
        ]);
    }
}