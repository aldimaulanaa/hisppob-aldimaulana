<?= $this->extend('templates/header') ?>

<?= $this->section('content') ?>
<?php
    $showNavbar = true;
    $user = session()->get();
?>

<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Riwayat Transaksi</h2>
            <div class="balance-card">
                <small>Saldo Anda</small>
                <h3>Rp <?= number_format($user['balance'], 0, ',', '.') ?></h3>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card p-4">
            <!-- Filter Section -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <h4>Semua Transaksi</h4>
                </div>
                <div class="col-md-6">
                    <div class="d-flex gap-2 justify-content-end">
                        <select class="form-select" id="filterType" style="max-width: 200px;">
                            <option value="">Semua Tipe</option>
                            <option value="topup">Top Up</option>
                            <option value="payment">Pembayaran</option>
                        </select>
                        <select class="form-select" id="filterStatus" style="max-width: 200px;">
                            <option value="">Semua Status</option>
                            <option value="success">Berhasil</option>
                            <option value="pending">Pending</option>
                            <option value="failed">Gagal</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Transactions List -->
            <div id="transactionsList">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Memuat...</span>
                    </div>
                    <p class="mt-2">Memuat riwayat transaksi...</p>
                </div>
            </div>

            <!-- Load More Button -->
            <div class="text-center mt-4" id="loadMoreContainer" style="display: none;">
                <button class="btn btn-outline-primary" id="loadMoreBtn">
                    <i class="bi bi-arrow-down"></i> Tampilkan Lebih Banyak
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let currentPage = 1;
        let isLoading = false;
        let hasMore = true;
        let currentTypeFilter = '';
        let currentStatusFilter = '';

        const transactionsList = document.getElementById('transactionsList');
        const loadMoreContainer = document.getElementById('loadMoreContainer');
        const loadMoreBtn = document.getElementById('loadMoreBtn');
        const filterType = document.getElementById('filterType');
        const filterStatus = document.getElementById('filterStatus');

        // Load initial transactions
        loadTransactions();

        // Filter change event
        filterType.addEventListener('change', function() {
            currentTypeFilter = this.value;
            resetAndLoadTransactions();
        });

        filterStatus.addEventListener('change', function() {
            currentStatusFilter = this.value;
            resetAndLoadTransactions();
        });

        // Load more event
        loadMoreBtn.addEventListener('click', loadTransactions);

        function resetAndLoadTransactions() {
            currentPage = 1;
            hasMore = true;
            transactionsList.innerHTML = `
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Memuat...</span>
                    </div>
                    <p class="mt-2">Memuat riwayat transaksi...</p>
                </div>
            `;
            loadMoreContainer.style.display = 'none';
            loadTransactions();
        }

        async function loadTransactions() {
            if (isLoading || !hasMore) return;

            isLoading = true;
            loadMoreBtn.disabled = true;
            loadMoreBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Memuat...';

            try {
                let url = `<?= base_url('/api/transactions/history') ?>?limit=10&offset=${(currentPage - 1) * 10}`;
                
                if (currentTypeFilter) {
                    url += `&type=${currentTypeFilter}`;
                }
                if (currentStatusFilter) {
                    url += `&status=${currentStatusFilter}`;
                }

                const response = await fetch(url);
                const data = await response.json();

                if (data.status === 200) {
                    if (currentPage === 1) {
                        transactionsList.innerHTML = '';
                    }

                    if (data.data.transactions.length > 0) {
                        renderTransactions(data.data.transactions);
                        currentPage++;
                    } else {
                        hasMore = false;
                    }

                    // Show/hide load more button
                    if (data.data.transactions.length === 10 && hasMore) {
                        loadMoreContainer.style.display = 'block';
                    } else {
                        loadMoreContainer.style.display = 'none';
                    }

                    // Show empty state if no transactions
                    if (currentPage === 1 && data.data.transactions.length === 0) {
                        transactionsList.innerHTML = `
                            <div class="text-center py-5">
                                <i class="bi bi-receipt" style="font-size: 3rem; color: #6c757d;"></i>
                                <h5 class="mt-3">Belum ada transaksi</h5>
                                <p class="text-muted">Transaksi yang Anda lakukan akan muncul di sini</p>
                                <a href="<?= base_url('/topup') ?>" class="btn btn-primary mt-2">
                                    <i class="bi bi-wallet2"></i> Top Up Sekarang
                                </a>
                            </div>
                        `;
                    }
                } else {
                    throw new Error(data.message || 'Gagal memuat transaksi');
                }
            } catch (error) {
                console.error('Error:', error);
                transactionsList.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle"></i> Gagal memuat riwayat transaksi: ${error.message}
                    </div>
                `;
            } finally {
                isLoading = false;
                loadMoreBtn.disabled = false;
                loadMoreBtn.innerHTML = '<i class="bi bi-arrow-down"></i> Tampilkan Lebih Banyak';
            }
        }

        function renderTransactions(transactions) {
            transactions.forEach(transaction => {
                const transactionDate = new Date(transaction.created_at);
                const formattedDate = transactionDate.toLocaleDateString('id-ID', {
                    day: '2-digit',
                    month: 'long',
                    year: 'numeric'
                });
                const formattedTime = transactionDate.toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit'
                });

                const statusClass = {
                    'success': 'success',
                    'pending': 'warning',
                    'failed': 'danger'
                }[transaction.transaction_status] || 'secondary';

                const typeIcon = transaction.transaction_type === 'topup' ? 
                    '<i class="bi bi-arrow-down-circle text-success"></i>' : 
                    '<i class="bi bi-arrow-up-circle text-danger"></i>';

                const transactionElement = document.createElement('div');
                transactionElement.className = 'transaction-item';
                transactionElement.innerHTML = `
                    <div class="row align-items-center">
                        <div class="col-md-1 text-center">
                            ${typeIcon}
                        </div>
                        <div class="col-md-4">
                            <h6 class="mb-1">${transaction.service_name}</h6>
                            <small class="text-muted">${transaction.invoice_number}</small>
                        </div>
                        <div class="col-md-2">
                            <span class="badge bg-${statusClass}">
                                ${transaction.transaction_status}
                            </span>
                        </div>
                        <div class="col-md-2 text-end">
                            <strong class="${transaction.transaction_type === 'topup' ? 'text-success' : 'text-danger'}">
                                ${transaction.transaction_type === 'topup' ? '+' : '-'} Rp ${parseInt(transaction.total_amount).toLocaleString('id-ID')}
                            </strong>
                        </div>
                        <div class="col-md-3 text-end">
                            <small class="text-muted">${formattedDate}</small><br>
                            <small class="text-muted">${formattedTime}</small>
                        </div>
                    </div>
                `;

                transactionsList.appendChild(transactionElement);
            });
        }
    });
</script>

<style>
    .transaction-item {
        border-bottom: 1px solid #eee;
        padding: 1rem 0;
        transition: background-color 0.2s ease;
    }

    .transaction-item:last-child {
        border-bottom: none;
    }

    .transaction-item:hover {
        background-color: #f8f9fa;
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

    #loadMoreContainer {
        margin-top: 2rem;
    }
</style>
<?= $this->endSection() ?>