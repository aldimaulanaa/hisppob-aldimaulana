<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'email', 
        'first_name', 
        'last_name', 
        'password', 
        'profile_image', 
        'balance', 
        'api_token', 
        'email_verified_at'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $validationRules      = [
        'email'     => 'required|valid_email|is_unique[users.email,id,{id}]',
        'first_name' => 'required|min_length[2]|max_length[100]',
        'last_name'  => 'required|min_length[2]|max_length[100]',
        'password'   => 'required|min_length[6]',
    ];
    protected $validationMessages   = [
        'email' => [
            'required' => 'Email harus diisi',
            'valid_email' => 'Format email tidak valid',
            'is_unique' => 'Email sudah terdaftar'
        ],
        'first_name' => [
            'required' => 'Nama depan harus diisi',
            'min_length' => 'Nama depan minimal 2 karakter',
            'max_length' => 'Nama depan maksimal 100 karakter'
        ],
        'last_name' => [
            'required' => 'Nama belakang harus diisi',
            'min_length' => 'Nama belakang minimal 2 karakter',
            'max_length' => 'Nama belakang maksimal 100 karakter'
        ],
        'password' => [
            'required' => 'Password harus diisi',
            'min_length' => 'Password minimal 6 karakter'
        ]
    ];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;
    protected $allowCallbacks = true;
    protected $beforeInsert   = ['hashPassword'];
    protected $beforeUpdate   = ['hashPassword'];

    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password']) && !empty($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        } else {
            unset($data['data']['password']);
        }
        return $data;
    }

    public function findByEmail($email)
    {
        return $this->where('email', $email)->first();
    }

    public function verifyPassword($password, $hashedPassword)
    {
        return password_verify($password, $hashedPassword);
    }

    public function updateBalance($userId, $amount)
    {
        return $this->set('balance', 'balance + ' . $amount, false)
        ->where('id', $userId)
        ->update();
    }

    public function getUserWithFullName($userId)
    {
        $user = $this->find($userId);
        if ($user) {
            $user['full_name'] = $user['first_name'] . ' ' . $user['last_name'];
        }
        return $user;
    }

    public function updateProfileImage($userId, $imagePath)
    {
        return $this->set('profile_image', $imagePath)
        ->where('id', $userId)
        ->update();
    }
}