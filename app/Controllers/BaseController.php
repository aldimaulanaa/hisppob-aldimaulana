<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\API\ResponseTrait;

class BaseController extends Controller
{
    use ResponseTrait;

    protected $session;
    protected $validation;
    protected $userModel;
    protected $serviceModel;
    protected $transactionModel;
    protected $bannerModel;
    protected $paymentMethodModel;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        helper(['form', 'url', 'session']);

        $this->session = \Config\Services::session();
        $this->validation = \Config\Services::validation();
        $this->userModel = new \App\Models\UserModel();
        $this->serviceModel = new \App\Models\ServiceModel();
        $this->transactionModel = new \App\Models\TransactionModel();
        $this->bannerModel = new \App\Models\BannerModel();
        $this->paymentMethodModel = new \App\Models\PaymentMethodModel();
    }

    protected function isLoggedIn()
    {
        return $this->session->has('logged_in') && $this->session->get('logged_in') === true;
    }

  
    protected function getCurrentUser()
    {
        if ($this->isLoggedIn()) {
            return [
                'id' => $this->session->get('user_id'),
                'email' => $this->session->get('email'),
                'first_name' => $this->session->get('first_name'),
                'last_name' => $this->session->get('last_name'),
                'balance' => $this->session->get('balance'),
                'profile_image' => $this->session->get('profile_image')
            ];
        }
        return null;
    }

    protected function apiResponse($data = null, $message = 'Success', $status = 200, $errors = [])
    {
        $response = [
            'status' => $status,
            'message' => $message,
            'data' => $data
        ];

        if (!empty($errors)) {
            $response['errors'] = $errors;
        }

        return $this->respond($response, $status);
    }

    protected function validateRequest($rules, $messages = [])
    {
        if ($this->validation->setRules($rules, $messages)->withRequest($this->request)->run()) {
            return true;
        }

        return false;
    }

    protected function getValidationErrors()
    {
        return $this->validation->getErrors();
    }

    protected function isAjaxRequest()
    {
        return $this->request->isAJAX();
    }

    protected function requireAuth()
    {
        if (!$this->isLoggedIn()) {
            if ($this->isAjaxRequest()) {
                return $this->response->setStatusCode(401)->setJSON([
                    'status' => 401,
                    'message' => 'Unauthorized. Please login first.'
                ]);
            } else {
                return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
            }
        }
        return null;
    }

    protected function getUserId()
    {
        return $this->session->get('user_id');
    }

    protected function updateSessionBalance($newBalance)
    {
        $this->session->set('balance', $newBalance);
    }
}