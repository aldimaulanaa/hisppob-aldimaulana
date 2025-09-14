<?php

namespace App\Controllers;

use App\Models\TransactionModel;
use App\Models\UserModel;

class TopUpController extends BaseController
{
    public function index()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/login');
        }

        $user = $this->getCurrentUser();
        $paymentMethods = $this->paymentMethodModel->getActivePaymentMethods();

        $data = [
            'title' => 'Top Up - SIMS PPOB',
            'user' => $user,
            'paymentMethods' => $paymentMethods,
            'showNavbar' => true
        ];

        return view('topup/index', $data);
    }

    public function processTopUp()
    {
        if (!$this->isLoggedIn()) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => 401,
                'message' => 'Unauthorized. Please login first.'
            ]);
        }

        $userId = $this->session->get('user_id');

        $rules = [
            'amount' => 'required|numeric|greater_than_equal_to[10000]|less_than_equal_to[1000000]',
            'payment_method' => 'required'
        ];

        $messages = [
            'amount' => [
                'required' => 'Nominal harus diisi',
                'numeric' => 'Nominal harus berupa angka',
                'greater_than_equal_to' => 'Minimum nominal adalah Rp 10.000',
                'less_than_equal_to' => 'Maksimum nominal adalah Rp 1.000.000'
            ],
            'payment_method' => [
                'required' => 'Pilih metode pembayaran'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 422,
                'message' => 'Validation failed',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $amount = (float) $this->request->getPost('amount');
        $paymentMethod = $this->request->getPost('payment_method');
        $transactionModel = new TransactionModel();
        $invoiceNumber = $transactionModel->generateInvoiceNumber();

        $transactionData = [
            'invoice_number' => $invoiceNumber,
            'user_id' => $userId,
            'service_code' => 'TOPUP',
            'service_name' => 'Top Up Saldo',
            'transaction_type' => 'topup',
            'total_amount' => $amount,
            'transaction_status' => 'pending',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        try {
            if ($transactionModel->insert($transactionData)) {
                return $this->response->setJSON([
                    'status' => 200,
                    'message' => 'Top up process started',
                    'data' => [
                        'invoice_number' => $invoiceNumber,
                        'amount' => $amount,
                        'payment_method' => $paymentMethod
                    ]
                ]);
            } else {
                throw new \Exception('Failed to save transaction');
            }
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 500,
                'message' => 'Failed to process top up: ' . $e->getMessage()
            ]);
        }
    }

    public function confirmTopUp($invoiceNumber)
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
                'message' => 'Transaction not found'
            ]);
        }

        try {
            $transactionModel->update($transaction['id'], [
                'transaction_status' => 'success',
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            $userModel = new UserModel();
            $user = $userModel->find($userId);
            
            $newBalance = $user['balance'] + $transaction['total_amount'];
            $userModel->update($userId, [
                'balance' => $newBalance,
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            $this->session->set('balance', $newBalance);

            return $this->response->setJSON([
                'status' => 200,
                'message' => 'Top up successful',
                'data' => [
                    'new_balance' => $newBalance,
                    'amount_added' => $transaction['total_amount']
                ]
            ]);

        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 500,
                'message' => 'Failed to confirm top up: ' . $e->getMessage()
            ]);
        }
    }

    public function getTopUpHistory()
    {
        if (!$this->isLoggedIn()) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => 401,
                'message' => 'Unauthorized. Please login first.'
            ]);
        }

        $userId = $this->session->get('user_id');
        $limit = $this->request->getGet('limit') ?? 5;
        $offset = $this->request->getGet('offset') ?? 0;

        $transactionModel = new TransactionModel();
        $transactions = $transactionModel->where('user_id', $userId)
        ->where('transaction_type', 'topup')
        ->orderBy('created_at', 'DESC')
        ->findAll($limit, $offset);

        $totalTransactions = $transactionModel->where('user_id', $userId)
        ->where('transaction_type', 'topup')
        ->countAllResults();

        return $this->response->setJSON([
            'status' => 200,
            'message' => 'Top up history retrieved',
            'data' => [
                'transactions' => $transactions,
                'total' => $totalTransactions,
                'limit' => $limit,
                'offset' => $offset
            ]
        ]);
    }
}