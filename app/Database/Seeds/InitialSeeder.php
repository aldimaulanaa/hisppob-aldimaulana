<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class InitialSeeder extends Seeder
{
    public function run()
    {
        $this->truncateTables();
        $this->seedUsers();
        $this->seedServices();
        $this->seedBanners();
        $this->seedPaymentMethods();
        $this->seedTransactions();
        
        echo "Initial data seeded successfully!\n";
    }
    
    protected function truncateTables()
    {
        $this->db->query('SET FOREIGN_KEY_CHECKS=0');
        $tables = ['transactions', 'payment_methods', 'banners', 'services', 'users'];
        foreach ($tables as $table) {
            if ($this->db->tableExists($table)) {
                $this->db->table($table)->truncate();
                echo "Truncated table: $table\n";
            }
        }

        $this->db->query('SET FOREIGN_KEY_CHECKS=1');
    }
    
    protected function seedUsers()
    {
        $userData = [
            [
                'email' => 'kristanto@example.com',
                'first_name' => 'Kristanto',
                'last_name' => 'Wibowo',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'profile_image' => null,
                'balance' => 500000.00,
                'api_token' => 'sample_token_' . time() . '_1',
                'email_verified_at' => Time::now(),
                'created_at' => Time::now(),
                'updated_at' => Time::now()
            ],
            [
                'email' => 'test@example.com',
                'first_name' => 'Test',
                'last_name' => 'User',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'profile_image' => null,
                'balance' => 250000.00,
                'api_token' => 'sample_token_' . time() . '_2',
                'email_verified_at' => Time::now(),
                'created_at' => Time::now(),
                'updated_at' => Time::now()
            ]
        ];
        
        try {
            $this->db->table('users')->insertBatch($userData);
            echo "Users seeded successfully!\n";
        } catch (\Exception $e) {
            echo "Error seeding users: " . $e->getMessage() . "\n";
            foreach ($userData as $user) {
                try {
                    $this->db->table('users')->insert($user);
                    echo "User {$user['email']} seeded successfully!\n";
                } catch (\Exception $e) {
                    echo "Error seeding user {$user['email']}: " . $e->getMessage() . "\n";
                }
            }
        }
    }
    
    protected function seedServices()
    {
        $services = [
            [
                'service_code' => 'PLN',
                'service_name' => 'Listrik',
                'service_icon' => '/assets/image/icon/Listrik.png',
                'service_tariff' => 50000.00,
                'service_description' => 'Pembayaran tagihan listrik',
                'is_active' => 1,
                'created_at' => Time::now(),
                'updated_at' => Time::now()
            ],
            [
                'service_code' => 'PULSA',
                'service_name' => 'Pulsa',
                'service_icon' => '/assets/image/icon/Pulsa.png',
                'service_tariff' => 0.00,
                'service_description' => 'Isi ulang pulsa',
                'is_active' => 1,
                'created_at' => Time::now(),
                'updated_at' => Time::now()
            ],
            [
                'service_code' => 'MUSIK',
                'service_name' => 'Musik',
                'service_icon' => '/assets/image/icon/Musik.png',
                'service_tariff' => 50000.00,
                'service_description' => 'Langganan layanan musik',
                'is_active' => 1,
                'created_at' => Time::now(),
                'updated_at' => Time::now()
            ],
            [
                'service_code' => 'TV',
                'service_name' => 'TV Langganan',
                'service_icon' => '/assets/image/icon/TV.png',
                'service_tariff' => 150000.00,
                'service_description' => 'Pembayaran TV berlangganan',
                'is_active' => 1,
                'created_at' => Time::now(),
                'updated_at' => Time::now()
            ],
            [
                'service_code' => 'PAKET_DATA',
                'service_name' => 'Paket Data',
                'service_icon' => '/assets/image/icon/PaketData.png',
                'service_tariff' => 0.00,
                'service_description' => 'Pembelian paket data internet',
                'is_active' => 1,
                'created_at' => Time::now(),
                'updated_at' => Time::now()
            ],
            [
                'service_code' => 'VOUCHER_GAME',
                'service_name' => 'Voucher Game',
                'service_icon' => '/assets/image/icon/Game.png',
                'service_tariff' => 0.00,
                'service_description' => 'Pembelian voucher game',
                'is_active' => 1,
                'created_at' => Time::now(),
                'updated_at' => Time::now()
            ],
            [
                'service_code' => 'VOUCHER_MAKANAN',
                'service_name' => 'Voucher Makanan',
                'service_icon' => '/assets/image/icon/VoucherMakanan.png',
                'service_tariff' => 0.00,
                'service_description' => 'Pembelian voucher makanan',
                'is_active' => 1,
                'created_at' => Time::now(),
                'updated_at' => Time::now()
            ],
            [
                'service_code' => 'QURBAN',
                'service_name' => 'Qurban',
                'service_icon' => '/assets/image/icon/Kurban.png',
                'service_tariff' => 2500000.00,
                'service_description' => 'Pembayaran hewan qurban',
                'is_active' => 1,
                'created_at' => Time::now(),
                'updated_at' => Time::now()
            ],
            [
                'service_code' => 'ZAKAT',
                'service_name' => 'Zakat',
                'service_icon' => '/assets/image/icon/Zakat.png',
                'service_tariff' => 0.00,
                'service_description' => 'Pembayaran zakat',
                'is_active' => 1,
                'created_at' => Time::now(),
                'updated_at' => Time::now()
            ]
        ];
        
        $this->db->table('services')->insertBatch($services);
        echo "Services seeded successfully!\n";
    }
    
    protected function seedBanners()
    {
        $banners = [
            [
                'banner_name' => '',
                'banner_image' => '/assets/image/banner/banner1.png',
                'description' => '',
                'is_active' => 1,
                'created_at' => Time::now(),
                'updated_at' => Time::now()
            ],
            [
                'banner_name' => '',
                'banner_image' => '/assets/image/banner/banner2.png',
                'description' => '',
                'is_active' => 1,
                'created_at' => Time::now(),
                'updated_at' => Time::now()
            ],
            [
                'banner_name' => '',
                'banner_image' => '/assets/image/banner/banner3.png',
                'description' => '',
                'is_active' => 1,
                'created_at' => Time::now(),
                'updated_at' => Time::now()
            ],
            [
                'banner_name' => '',
                'banner_image' => '/assets/image/banner/banner4.png',
                'description' => '',
                'is_active' => 1,
                'created_at' => Time::now(),
                'updated_at' => Time::now()
            ]
        ];
        
        $this->db->table('banners')->insertBatch($banners);
        echo "Banners seeded successfully!\n";
    }
    
    protected function seedPaymentMethods()
    {
        $paymentMethods = [
            [
                'payment_code' => 'BANK_BCA',
                'payment_name' => 'BCA',
                'payment_icon' => '/assets/image/icon/BCA.png',
                'is_active' => 1,
                'created_at' => Time::now(),
                'updated_at' => Time::now()
            ],
            [
                'payment_code' => 'BANK_BRI',
                'payment_name' => 'BRI',
                'payment_icon' => '/assets/image/icon/BRI.png',
                'is_active' => 1,
                'created_at' => Time::now(),
                'updated_at' => Time::now()
            ],
            [
                'payment_code' => 'BANK_BNI',
                'payment_name' => 'BNI',
                'payment_icon' => '/assets/image/icon/BNI.png',
                'is_active' => 1,
                'created_at' => Time::now(),
                'updated_at' => Time::now()
            ],
            [
                'payment_code' => 'BANK_MANDIRI',
                'payment_name' => 'Mandiri',
                'payment_icon' => '/assets/image/icon/Mandiri.png',
                'is_active' => 1,
                'created_at' => Time::now(),
                'updated_at' => Time::now()
            ],
            [
                'payment_code' => 'OVO',
                'payment_name' => 'OVO',
                'payment_icon' => '/assets/image/icon/OVO.png',
                'is_active' => 1,
                'created_at' => Time::now(),
                'updated_at' => Time::now()
            ],
            [
                'payment_code' => 'GOPAY',
                'payment_name' => 'GoPay',
                'payment_icon' => '/assets/image/icon/GoPay.png',
                'is_active' => 1,
                'created_at' => Time::now(),
                'updated_at' => Time::now()
            ],
            [
                'payment_code' => 'DANA',
                'payment_name' => 'DANA',
                'payment_icon' => '/assets/image/icon/DANA.png',
                'is_active' => 1,
                'created_at' => Time::now(),
                'updated_at' => Time::now()
            ],
            [
                'payment_code' => 'LINKAJA',
                'payment_name' => 'LinkAja',
                'payment_icon' => '/assets/image/icon/LinkAja.png',
                'is_active' => 1,
                'created_at' => Time::now(),
                'updated_at' => Time::now()
            ]
        ];
        
        $this->db->table('payment_methods')->insertBatch($paymentMethods);
        echo "Payment methods seeded successfully!\n";
    }
    
    protected function seedTransactions()
    {
        $user = $this->db->table('users')->where('email', 'kristanto@example.com')->get()->getRow();
        
        if (!$user) {
            echo "User not found for transactions seeding! Skipping transactions.\n";
            return;
        }
        
        $transactions = [
            [
                'invoice_number' => 'INV-' . date('YmdHis') . '-001',
                'user_id' => $user->id,
                'service_code' => 'PLN',
                'service_name' => 'Listrik',
                'transaction_type' => 'payment',
                'total_amount' => 50000.00,
                'transaction_status' => 'success',
                'created_at' => Time::now()->subDays(5),
                'updated_at' => Time::now()->subDays(5)
            ],
            [
                'invoice_number' => 'INV-' . date('YmdHis') . '-002',
                'user_id' => $user->id,
                'service_code' => 'PDAM',
                'service_name' => 'Air',
                'transaction_type' => 'payment',
                'total_amount' => 35000.00,
                'transaction_status' => 'success',
                'created_at' => Time::now()->subDays(3),
                'updated_at' => Time::now()->subDays(3)
            ],
            [
                'invoice_number' => 'INV-' . date('YmdHis') . '-003',
                'user_id' => $user->id,
                'service_code' => 'TOPUP',
                'service_name' => 'Top Up',
                'transaction_type' => 'topup',
                'total_amount' => 200000.00,
                'transaction_status' => 'success',
                'created_at' => Time::now()->subDays(2),
                'updated_at' => Time::now()->subDays(2)
            ],
            [
                'invoice_number' => 'INV-' . date('YmdHis') . '-004',
                'user_id' => $user->id,
                'service_code' => 'PULSA',
                'service_name' => 'Pulsa',
                'transaction_type' => 'payment',
                'total_amount' => 50000.00,
                'transaction_status' => 'success',
                'created_at' => Time::now()->subDays(1),
                'updated_at' => Time::now()->subDays(1)
            ],
            [
                'invoice_number' => 'INV-' . date('YmdHis') . '-005',
                'user_id' => $user->id,
                'service_code' => 'TV',
                'service_name' => 'TV Langganan',
                'transaction_type' => 'payment',
                'total_amount' => 150000.00,
                'transaction_status' => 'pending',
                'created_at' => Time::now(),
                'updated_at' => Time::now()
            ]
        ];
        
        $this->db->table('transactions')->insertBatch($transactions);
        echo "Transactions seeded successfully!\n";
    }
}