<?= $this->extend('templates/header') ?>

<?= $this->section('content') ?>
<?php
    $showNavbar = true;
    $user = session()->get();
?>

<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Top Up Saldo</h2>
            <div class="balance-card">
                <small>Saldo Anda</small>
                <h3>Rp <?= number_format($user['balance'], 0, ',', '.') ?></h3>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card p-4">
            <h4 class="mb-4">Pilih Nominal Top Up</h4>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form id="topupForm">
                <div class="row mb-4">
                    <div class="col-md-3 col-6 mb-3">
                        <div class="topup-amount" data-amount="10000">
                            <h5>Rp 10.000</h5>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="topup-amount" data-amount="20000">
                            <h5>Rp 20.000</h5>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="topup-amount" data-amount="50000">
                            <h5>Rp 50.000</h5>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="topup-amount" data-amount="100000">
                            <h5>Rp 100.000</h5>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="topup-amount" data-amount="200000">
                            <h5>Rp 200.000</h5>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="topup-amount" data-amount="500000">
                            <h5>Rp 500.000</h5>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="topup-amount" data-amount="1000000">
                            <h5>Rp 1.000.000</h5>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="topup-amount custom-amount">
                            <h5>Custom</h5>
                        </div>
                    </div>
                </div>

                <div class="row mb-4" id="customAmountSection" style="display: none;">
                    <div class="col-md-6">
                        <label for="custom_amount" class="form-label">Masukkan Nominal Custom</label>
                        <input type="number" class="form-control" id="custom_amount" name="custom_amount" 
                               min="10000" max="1000000" placeholder="Min. 10.000 - Max. 1.000.000">
                        <div class="form-text">Minimum Rp 10.000 - Maksimum Rp 1.000.000</div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-12">
                        <h5 class="mb-3">Pilih Metode Pembayaran</h5>
                        <div class="row">
                            <?php foreach ($paymentMethods as $method): ?>
                            <div class="col-md-3 col-6 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" 
                                           id="method_<?= $method['payment_code'] ?>" value="<?= $method['payment_code'] ?>">
                                    <label class="form-check-label" for="method_<?= $method['payment_code'] ?>">
                                        <?= $method['payment_name'] ?>
                                    </label>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5>Ringkasan Top Up</h5>
                                <div id="selectedAmountDisplay">
                                    <p class="text-muted">Pilih nominal terlebih dahulu</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100" id="topupButton" disabled>
                    <i class="bi bi-wallet2"></i> Top Up Sekarang
                </button>
            </form>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-4">
            <h5 class="mb-3">Informasi Top Up</h5>
            <div class="alert alert-info">
                <h6><i class="bi bi-info-circle"></i> Ketentuan Top Up:</h6>
                <ul class="mb-0">
                    <li>Minimum nominal: Rp 10.000</li>
                    <li>Maksimum nominal: Rp 1.000.000</li>
                    <li>Proses top up instan</li>
                    <li>Tidak ada biaya admin</li>
                </ul>
            </div>

            <h6 class="mt-4">Riwayat Top Up Terbaru</h6>
            <div id="recentTopups">
                <p class="text-muted">Memuat riwayat...</p>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let selectedAmount = 0;
        const topupButton = document.getElementById('topupButton');
        const selectedAmountDisplay = document.getElementById('selectedAmountDisplay');
        const customAmountSection = document.getElementById('customAmountSection');
        const customAmountInput = document.getElementById('custom_amount');
        const recentTopups = document.getElementById('recentTopups');
        loadRecentTopups();

        document.querySelectorAll('.topup-amount').forEach(item => {
            item.addEventListener('click', function() {
                document.querySelectorAll('.topup-amount').forEach(el => {
                    el.classList.remove('selected');
                });

                this.classList.add('selected');

                if (this.classList.contains('custom-amount')) {
                    customAmountSection.style.display = 'block';
                    selectedAmount = 0;
                    updateButtonState();
                } else {
                    customAmountSection.style.display = 'none';
                    selectedAmount = parseInt(this.dataset.amount);
                    updateDisplay();
                    updateButtonState();
                }
            });
        });

        customAmountInput.addEventListener('input', function() {
            selectedAmount = parseInt(this.value) || 0;
            updateDisplay();
            updateButtonState();
        });

        document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
            radio.addEventListener('change', updateButtonState);
        });

        function updateDisplay() {
            if (selectedAmount > 0) {
                selectedAmountDisplay.innerHTML = `
                    <p><strong>Nominal:</strong> Rp ${selectedAmount.toLocaleString('id-ID')}</p>
                `;
            } else {
                selectedAmountDisplay.innerHTML = '<p class="text-muted">Pilih nominal terlebih dahulu</p>';
            }
        }

        function updateButtonState() {
            const paymentMethodSelected = document.querySelector('input[name="payment_method"]:checked');
            const isAmountValid = selectedAmount >= 10000 && selectedAmount <= 1000000;
            
            topupButton.disabled = !(isAmountValid && paymentMethodSelected);
        }

        function loadRecentTopups() {
            fetch('<?= base_url('/api/transactions/history') ?>?limit=3&type=topup')
                .then(response => response.json())
                .then(data => {
                    if (data.status === 200 && data.data.transactions.length > 0) {
                        let html = '';
                        data.data.transactions.forEach(transaction => {
                            html += `
                                <div class="transaction-item">
                                    <small>${new Date(transaction.created_at).toLocaleDateString('id-ID')}</small>
                                    <p class="mb-0">Rp ${parseInt(transaction.total_amount).toLocaleString('id-ID')}</p>
                                    <span class="badge bg-${transaction.transaction_status === 'success' ? 'success' : 'warning'}">
                                        ${transaction.transaction_status}
                                    </span>
                                </div>
                            `;
                        });
                        recentTopups.innerHTML = html;
                    } else {
                        recentTopups.innerHTML = '<p class="text-muted">Belum ada riwayat top up</p>';
                    }
                })
                .catch(error => {
                    console.error('Error loading recent topups:', error);
                    recentTopups.innerHTML = '<p class="text-muted">Gagal memuat riwayat</p>';
                });
        }

        document.getElementById('topupForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
            
            if (!paymentMethod) {
                alert('Pilih metode pembayaran terlebih dahulu');
                return;
            }

            const formData = new FormData();
            formData.append('amount', selectedAmount);
            formData.append('payment_method', paymentMethod.value);
            formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

            topupButton.disabled = true;
            topupButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Memproses...';

            try {
                const response = await fetch('<?= base_url('/api/topup/process') ?>', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await response.json();

                if (data.status === 200) {
                    alert('Top up berhasil! Saldo akan segera ditambahkan.');
                    window.location.reload();
                } else {
                    alert('Top up gagal: ' + (data.message || 'Terjadi kesalahan'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat melakukan top up');
            } finally {
                topupButton.disabled = false;
                topupButton.innerHTML = '<i class="bi bi-wallet2"></i> Top Up Sekarang';
            }
        });
    });
</script>

<style>
    .topup-amount {
        border: 2px solid #dee2e6;
        border-radius: 12px;
        padding: 15px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        background: white;
    }

    .topup-amount:hover {
        border-color: #0d6efd;
        background-color: #f8f9fa;
    }

    .topup-amount.selected {
        border-color: #0d6efd;
        background-color: #e8f4ff;
        transform: scale(1.05);
    }

    .topup-amount h5 {
        margin: 0;
        font-weight: 600;
    }

    .transaction-item {
        border-bottom: 1px solid #eee;
        padding: 10px 0;
    }

    .transaction-item:last-child {
        border-bottom: none;
    }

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
</style>
<?= $this->endSection() ?>