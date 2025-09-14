<?= $this->extend('templates/header') ?>

<?= $this->section('content') ?>
<?php
    $showNavbar = true;
    $user = session()->get();
?>

<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Selamat datang, <?= $user['first_name'] . ' ' . $user['last_name'] ?></h2>
            <div class="balance-card">
                <small>Saldo Anda</small>
                <h3>Rp <?= number_format($user['balance'], 0, ',', '.') ?></h3>
            </div>
        </div>
    </div>
</div>

<!-- Banner Slider -->
<div class="row mb-4">
    <div class="col-md-12">
        <div id="bannerCarousel" class="carousel slide banner-slider" data-bs-ride="carousel">
            <div class="carousel-inner">
                <?php if (!empty($banners)): ?>
                    <?php foreach ($banners as $index => $banner): ?>
                    <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                        <img src="<?= base_url($banner['banner_image']) ?>" 
                             class="d-block w-100" 
                             alt="<?= $banner['banner_name'] ?>" 
                             style="height: 200px; object-fit: cover; border-radius: 12px;">
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="carousel-item active">
                        <img src="https://via.placeholder.com/800x400/007bff/ffffff?text=Selamat+Datang+di+SIMS+PPOB" 
                             class="d-block w-100" 
                             alt="Welcome Banner"
                             style="height: 200px; object-fit: cover; border-radius: 12px;">
                    </div>
                <?php endif; ?>
            </div>
            <?php if (!empty($banners) && count($banners) > 1): ?>
            <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Services Grid -->
<div class="row mb-4">
    <div class="col-md-12">
        <h4 class="mb-4">Temukan layanan menarik</h4>
        <div class="row">
            <?php if (!empty($services)): ?>
                <?php foreach ($services as $service): ?>
                <div class="col-md-3 col-6 mb-3">
                    <div class="card service-card p-3 text-center">
                        <div class="service-icon mx-auto">
                            <?php if (file_exists(FCPATH . $service['service_icon'])): ?>
                                <img src="<?= base_url($service['service_icon']) ?>" alt="<?= $service['service_name'] ?>" width="30" height="30">
                            <?php else: ?>
                                <i class="bi bi-lightning-charge"></i>
                            <?php endif; ?>
                        </div>
                        <h6 class="mt-2"><?= $service['service_name'] ?></h6>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Layanan sedang tidak tersedia.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card p-3">
            <div class="row">
                <div class="col-md-4 text-center">
                    <a href="<?= base_url('/topup') ?>" class="btn btn-outline-primary w-100 mb-2">
                        <i class="bi bi-wallet2"></i><br>
                        Top Up
                    </a>
                </div>
                <div class="col-md-4 text-center">
                    <a href="<?= base_url('/transactions') ?>" class="btn btn-outline-primary w-100 mb-2">
                        <i class="bi bi-clock-history"></i><br>
                        Transaksi
                    </a>
                </div>
                <div class="col-md-4 text-center">
                    <a href="<?= base_url('/profile') ?>" class="btn btn-outline-primary w-100 mb-2">
                        <i class="bi bi-person"></i><br>
                        Profile
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Load balance periodically
        setInterval(loadBalance, 30000);
        
        async function loadBalance() {
            try {
                const response = await fetch('<?= base_url('/api/balance') ?>');
                const data = await response.json();
                
                if (data.status === 200) {
                    document.querySelector('.balance-card h3').textContent = 
                        'Rp ' + new Intl.NumberFormat('id-ID').format(data.data.balance);
                }
            } catch (error) {
                console.error('Error loading balance:', error);
            }
        }
    });
</script>

<style>
    .balance-card {
        background: linear-gradient(135deg, #0d6efd, #0b5ed7);
        color: white;
        border-radius: 16px;
        padding: 20px;
        min-width: 200px;
        text-align: center;
    }
    
    .balance-card h3 {
        margin: 0;
        font-weight: bold;
    }

    .service-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e9ecef;
        margin: 0 auto;
    }

    .service-card {
        transition: transform 0.3s;
        cursor: pointer;
        border: none;
        border-radius: 12px;
    }

    .service-card:hover {
        transform: translateY(-5px);
    }

    .banner-slider {
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .btn-outline-primary {
        border-radius: 8px;
        padding: 15px 10px;
    }

    @media (max-width: 768px) {
        .balance-card {
            min-width: auto;
            margin-top: 15px;
        }
        
        .service-card {
            margin-bottom: 15px;
        }
    }
</style>
<?= $this->endSection() ?>