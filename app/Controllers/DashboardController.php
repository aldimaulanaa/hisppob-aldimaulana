<?php

namespace App\Controllers;

class DashboardController extends BaseController
{
    public function index()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/login');
        }

        $user = $this->getCurrentUser();
        $services = $this->serviceModel->getActiveServices();
        $banners = $this->bannerModel->getActiveBanners();

        $data = [
            'title' => 'Dashboard - SIMS PPOB',
            'user' => $user,
            'services' => $services,
            'banners' => $banners
        ];

        return view('dashboard/index', $data);
    }

    public function getBalance()
    {
        if (!$this->isLoggedIn()) {
            return $this->apiResponse(null, 'Unauthorized', 401);
        }

        $user = $this->getCurrentUser();

        return $this->apiResponse([
            'balance' => $user['balance']
        ], 'Balance retrieved successfully');
    }
}