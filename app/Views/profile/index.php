<?= $this->extend('templates/header') ?>

<?= $this->section('content') ?>
<?php
    $showNavbar = true;
    $user = session()->get();
?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card p-4">
            <!-- Profile Header -->
            <div class="text-center mb-4">
                <div class="position-relative d-inline-block">
                    <img src="<?= $user['profile_image'] ? base_url($user['profile_image']) : 'https://via.placeholder.com/100x100?text=USER' ?>" 
                         class="profile-image" 
                         alt="Profile Picture"
                         id="profileImage">
                    
                    <!-- Upload Button -->
                    <form id="uploadImageForm" class="mt-3">
                        <input type="file" id="profile_image" name="profile_image" accept="image/*" style="display: none;">
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="document.getElementById('profile_image').click()">
                            <i class="bi bi-camera"></i> Ganti Foto
                        </button>
                    </form>
                </div>
                
                <h3 class="mt-3"><?= $user['first_name'] . ' ' . $user['last_name'] ?></h3>
                <p class="text-muted"><?= $user['email'] ?></p>
            </div>

            <!-- Balance Card -->
            <div class="card balance-card mb-4">
                <div class="card-body text-center">
                    <small class="text-white-50">Saldo Anda</small>
                    <h3 class="text-white mb-0">Rp <?= number_format($user['balance'], 0, ',', '.') ?></h3>
                </div>
            </div>

            <!-- Profile Form -->
            <form id="profileForm">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?= $user['email'] ?>" required readonly
                                   style="background-color: #f8f9fa;">
                            <div class="form-text">Email tidak dapat diubah</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="first_name" class="form-label">Nama Depan</label>
                            <input type="text" class="form-control" id="first_name" name="first_name" 
                                   value="<?= $user['first_name'] ?>" required>
                            <div class="invalid-feedback" id="firstNameError"></div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="last_name" class="form-label">Nama Belakang</label>
                            <input type="text" class="form-control" id="last_name" name="last_name" 
                                   value="<?= $user['last_name'] ?>" required>
                            <div class="invalid-feedback" id="lastNameError"></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Member Sejak</label>
                            <input type="text" class="form-control" 
                                   value="<?= date('d F Y', strtotime($user['created_at'] ?? 'now')) ?>" 
                                   readonly style="background-color: #f8f9fa;">
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Simpan Perubahan
                    </button>
                    <a href="<?= base_url('/dashboard') ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <a href="<?= base_url('/logout') ?>" class="btn btn-outline-danger ms-auto">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </div>
            </form>
        </div>

        <!-- Additional Info Card -->
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-info-circle"></i> Informasi Akun</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <small class="text-muted">User ID</small>
                        <p class="mb-2"><?= $user['user_id'] ?></p>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Status</small>
                        <p class="mb-2">
                            <span class="badge bg-success">Aktif</span>
                        </p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <small class="text-muted">Total Transaksi</small>
                        <p class="mb-2" id="totalTransactions">Memuat...</p>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Terakhir Login</small>
                        <p class="mb-2"><?= date('d/m/Y H:i') ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const profileForm = document.getElementById('profileForm');
        const profileImage = document.getElementById('profileImage');
        const totalTransactionsEl = document.getElementById('totalTransactions');

        // Load transaction stats
        loadTransactionStats();

        // Handle profile image upload
        document.getElementById('profile_image').addEventListener('change', function(e) {
            if (this.files.length > 0) {
                const file = this.files[0];
                
                // Validate file size (max 100KB)
                if (file.size > 100 * 1024) {
                    alert('Ukuran file maksimal 100KB');
                    this.value = '';
                    return;
                }

                // Validate file type
                if (!file.type.startsWith('image/')) {
                    alert('Hanya file gambar yang diperbolehkan');
                    this.value = '';
                    return;
                }

                // Show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    profileImage.src = e.target.result;
                }
                reader.readAsDataURL(file);

                // Upload image
                uploadProfileImage(file);
            }
        });

        // Handle profile form submission
        profileForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const submitBtn = profileForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            // Reset error states
            document.getElementById('first_name').classList.remove('is-invalid');
            document.getElementById('last_name').classList.remove('is-invalid');
            document.getElementById('firstNameError').textContent = '';
            document.getElementById('lastNameError').textContent = '';

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Menyimpan...';

            try {
                const formData = new FormData();
                formData.append('first_name', document.getElementById('first_name').value);
                formData.append('last_name', document.getElementById('last_name').value);
                formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

                const response = await fetch('<?= base_url('/api/profile/update') ?>', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await response.json();

                if (data.status === 200) {
                    showNotification('Profile berhasil diperbarui', 'success');
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    if (data.errors) {
                        if (data.errors.first_name) {
                            document.getElementById('first_name').classList.add('is-invalid');
                            document.getElementById('firstNameError').textContent = data.errors.first_name;
                        }
                        if (data.errors.last_name) {
                            document.getElementById('last_name').classList.add('is-invalid');
                            document.getElementById('lastNameError').textContent = data.errors.last_name;
                        }
                    } else {
                        alert('Error: ' + (data.message || 'Terjadi kesalahan'));
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menyimpan profile');
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        });

        async function uploadProfileImage(file) {
            const formData = new FormData();
            formData.append('profile_image', file);
            formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

            try {
                const response = await fetch('<?= base_url('/api/profile/upload-image') ?>', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await response.json();

                if (data.status === 200) {
                    showNotification('Foto profil berhasil diubah', 'success');
                    profileImage.src = data.data.image_path;
                } else {
                    alert('Error: ' + (data.message || 'Gagal mengupload gambar'));
                    // Revert to original image
                    profileImage.src = '<?= $user['profile_image'] ? base_url($user['profile_image']) : 'https://via.placeholder.com/100x100?text=USER' ?>';
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengupload gambar');
                profileImage.src = '<?= $user['profile_image'] ? base_url($user['profile_image']) : 'https://via.placeholder.com/100x100?text=USER' ?>';
            }
        }

        async function loadTransactionStats() {
            try {
                const response = await fetch('<?= base_url('/api/transactions/summary') ?>');
                const data = await response.json();
                
                if (data.status === 200) {
                    totalTransactionsEl.textContent = data.data.total_transactions;
                } else {
                    totalTransactionsEl.textContent = 'Error';
                }
            } catch (error) {
                console.error('Error loading transaction stats:', error);
                totalTransactionsEl.textContent = 'Error';
            }
        }

        function showNotification(message, type = 'success') {
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
            notification.style.cssText = 'top: 20px; right: 20px; z-index: 1050; min-width: 300px;';
            notification.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;

            document.body.appendChild(notification);

            // Auto remove after 5 seconds
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 5000);
        }

        // Add input validation
        document.getElementById('first_name').addEventListener('input', function() {
            this.classList.remove('is-invalid');
        });

        document.getElementById('last_name').addEventListener('input', function() {
            this.classList.remove('is-invalid');
        });
    });
</script>

<style>
    .profile-image {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #0d6efd;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }

    .profile-image:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 12px rgba(0,0,0,0.15);
    }

    .balance-card {
        background: linear-gradient(135deg, #0d6efd, #0b5ed7);
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .balance-card h3 {
        font-weight: bold;
        margin: 0;
    }

    .card {
        border-radius: 16px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        border: none;
    }

    .card-header {
        background: #f8f9fa;
        border-bottom: 1px solid #eee;
        border-radius: 16px 16px 0 0 !important;
    }

    .btn {
        border-radius: 8px;
        padding: 10px 20px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: translateY(-2px);
    }

    .form-control {
        border-radius: 8px;
        padding: 12px;
        border: 1px solid #ddd;
    }

    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
    }

    .form-control:read-only {
        background-color: #f8f9fa;
    }

    @media (max-width: 768px) {
        .profile-image {
            width: 100px;
            height: 100px;
        }
        
        .d-flex.gap-2 {
            flex-direction: column;
        }
        
        .d-flex.gap-2 .btn {
            margin-bottom: 10px;
        }
        
        .d-flex.gap-2 .ms-auto {
            margin-left: 0 !important;
        }
    }
</style>
<?= $this->endSection() ?>