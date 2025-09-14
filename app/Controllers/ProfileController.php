<?php

namespace App\Controllers;

use App\Models\UserModel;

class ProfileController extends BaseController
{
    public function index()
    {
        // Check if user is logged in
        if (!$this->isLoggedIn()) {
            return redirect()->to('/login');
        }

        $user = $this->getCurrentUser();

        $data = [
            'title' => 'Profile - SIMS PPOB',
            'user' => $user,
            'showNavbar' => true
        ];

        return view('profile/index', $data);
    }

    public function updateProfile()
    {
        // Check if user is logged in
        if (!$this->isLoggedIn()) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => 401,
                'message' => 'Unauthorized. Please login first.'
            ]);
        }

        $userId = $this->session->get('user_id');

        // Validate input
        $rules = [
            'first_name' => 'required|min_length[2]|max_length[100]',
            'last_name' => 'required|min_length[2]|max_length[100]'
        ];

        $messages = [
            'first_name' => [
                'required' => 'Nama depan harus diisi',
                'min_length' => 'Nama depan minimal 2 karakter',
                'max_length' => 'Nama depan maksimal 100 karakter'
            ],
            'last_name' => [
                'required' => 'Nama belakang harus diisi',
                'min_length' => 'Nama belakang minimal 2 karakter',
                'max_length' => 'Nama belakang maksimal 100 karakter'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 422,
                'message' => 'Validation failed',
                'errors' => $this->validator->getErrors()
            ]);
        }

        // Prepare update data
        $updateData = [
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        try {
            $userModel = new UserModel();
            
            // Update user
            if ($userModel->update($userId, $updateData)) {
                // Update session
                $this->session->set([
                    'first_name' => $updateData['first_name'],
                    'last_name' => $updateData['last_name']
                ]);

                return $this->response->setJSON([
                    'status' => 200,
                    'message' => 'Profile updated successfully'
                ]);
            } else {
                throw new \Exception('Failed to update profile');
            }
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 500,
                'message' => 'Failed to update profile: ' . $e->getMessage()
            ]);
        }
    }

    public function updateProfileImage()
    {
        // Check if user is logged in
        if (!$this->isLoggedIn()) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => 401,
                'message' => 'Unauthorized. Please login first.'
            ]);
        }

        $userId = $this->session->get('user_id');

        // Validate file upload
        $validationRule = [
            'profile_image' => [
                'label' => 'Profile Image',
                'rules' => 'uploaded[profile_image]'
                    . '|is_image[profile_image]'
                    . '|mime_in[profile_image,image/jpg,image/jpeg,image/png]'
                    . '|max_size[profile_image,100]' // 100KB max size
            ]
        ];

        if (!$this->validate($validationRule)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 422,
                'message' => 'Validation failed',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $file = $this->request->getFile('profile_image');

        if ($file->isValid() && !$file->hasMoved()) {
            try {
                // Generate new file name
                $newName = $file->getRandomName();
                $uploadPath = WRITEPATH . 'uploads/profile_images/';

                // Create directory if not exists
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }

                // Move file
                if ($file->move($uploadPath, $newName)) {
                    // Update user profile image
                    $imagePath = 'writable/uploads/profile_images/' . $newName;
                    
                    $userModel = new UserModel();
                    if ($userModel->update($userId, [
                        'profile_image' => $imagePath,
                        'updated_at' => date('Y-m-d H:i:s')
                    ])) {
                        // Update session
                        $this->session->set('profile_image', $imagePath);

                        return $this->response->setJSON([
                            'status' => 200,
                            'message' => 'Profile image updated successfully',
                            'data' => [
                                'image_path' => base_url($imagePath)
                            ]
                        ]);
                    }
                }
            } catch (\Exception $e) {
                return $this->response->setStatusCode(500)->setJSON([
                    'status' => 500,
                    'message' => 'Failed to upload image: ' . $e->getMessage()
                ]);
            }
        }

        return $this->response->setStatusCode(500)->setJSON([
            'status' => 500,
            'message' => 'Failed to upload image'
        ]);
    }

    public function getProfile()
    {
        // Check if user is logged in
        if (!$this->isLoggedIn()) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => 401,
                'message' => 'Unauthorized. Please login first.'
            ]);
        }

        $user = $this->getCurrentUser();

        return $this->response->setJSON([
            'status' => 200,
            'message' => 'Profile retrieved successfully',
            'data' => [
                'user' => $user
            ]
        ]);
    }
}