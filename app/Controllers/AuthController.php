<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        if ($this->isLoggedIn()) {
            return redirect()->to('/dashboard');
        }

        $data = [
            'title' => 'Login - SIMS PPOB',
            'validation' => \Config\Services::validation(),
            'showNavbar' => false
        ];

        return view('auth/login', $data);
    }

    public function processLogin()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 400,
                'message' => 'Invalid request'
            ]);
        }

        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required|min_length[6]'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 422,
                'message' => 'Validation failed',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $userModel = new UserModel();
        $user = $userModel->where('email', $email)->first();

        if (!$user) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => 401,
                'message' => 'Email tidak ditemukan'
            ]);
        }

        if (!password_verify($password, $user['password'])) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => 401,
                'message' => 'Password salah'
            ]);
        }

        $session = session();
        $session->set([
            'user_id' => $user['id'],
            'email' => $user['email'],
            'first_name' => $user['first_name'],
            'last_name' => $user['last_name'],
            'balance' => $user['balance'],
            'profile_image' => $user['profile_image'],
            'logged_in' => true
        ]);

        return $this->response->setJSON([
            'status' => 200,
            'message' => 'Login berhasil',
            'data' => [
                'redirect' => base_url('/dashboard')
            ]
        ]);
    }

    public function register()
    {
        if ($this->isLoggedIn()) {
            return redirect()->to('/dashboard');
        }

        $data = [
            'title' => 'Register - SIMS PPOB',
            'validation' => \Config\Services::validation(),
            'showNavbar' => false
        ];

        return view('auth/register', $data);
    }

    public function processRegister()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 400,
                'message' => 'Invalid request'
            ]);
        }

        $rules = [
            'email' => 'required|valid_email|is_unique[users.email]',
            'first_name' => 'required|min_length[2]|max_length[100]',
            'last_name' => 'required|min_length[2]|max_length[100]',
            'password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 422,
                'message' => 'Validation failed',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $userData = [
            'email' => $this->request->getPost('email'),
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'balance' => 0,
            'email_verified_at' => date('Y-m-d H:i:s'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $userModel = new UserModel();
        if ($userModel->insert($userData)) {
            return $this->response->setStatusCode(201)->setJSON([
                'status' => 201,
                'message' => 'Registrasi berhasil. Silakan login.'
            ]);
        }

        return $this->response->setStatusCode(500)->setJSON([
            'status' => 500,
            'message' => 'Registrasi gagal'
        ]);
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        if (isset($_COOKIE['remember_token'])) {
            unset($_COOKIE['remember_token']);
            setcookie('remember_token', '', time() - 3600, '/');
        }

        return redirect()->to('/login');
    }
}