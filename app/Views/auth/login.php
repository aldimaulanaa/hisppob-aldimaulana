<?= $this->extend('templates/header') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center align-items-center min-vh-100">
    <div class="col-md-5">
        <div class="card p-4">
            <div class="text-center mb-4">
                <h2 class="text-primary fw-bold">SIMS PPOB</h2>
            </div>
            <h4 class="text-center mb-4">Masuk atau buat akun untuk memulai</h4>
            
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

            <form id="loginForm" action="<?= base_url('/login/process') ?>" method="POST">
                <?= csrf_field() ?>
                
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required 
                           value="<?= old('email') ?>">
                    <div class="invalid-feedback" id="emailError"></div>
                </div>
                
                <div class="mb-4">
                    <label for="password" class="form-label">Kata Sandi</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                    <div class="invalid-feedback" id="passwordError"></div>
                </div>
                
                <button type="submit" class="btn btn-primary w-100 mb-3">Masuk</button>
                
                <p class="text-center">Belum punya akun? <a href="<?= base_url('/register') ?>">Daftar di sini</a></p>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const loginForm = document.getElementById('loginForm');
        
        loginForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const submitBtn = loginForm.querySelector('button[type="submit"]');
            
            document.getElementById('email').classList.remove('is-invalid');
            document.getElementById('password').classList.remove('is-invalid');
            
            submitBtn.disabled = true;
            submitBtn.textContent = 'Memproses...';
            
            try {
                const formData = new FormData();
                formData.append('email', email);
                formData.append('password', password);
                formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
                
                const response = await fetch('<?= base_url('/login/process') ?>', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                
                const data = await response.json();
                
                if (data.status === 200) {
                    window.location.href = data.data.redirect;
                } else {
                    if (data.message && data.message.includes('Email')) {
                        document.getElementById('email').classList.add('is-invalid');
                        document.getElementById('emailError').textContent = data.message;
                    } else if (data.message && data.message.includes('Password')) {
                        document.getElementById('password').classList.add('is-invalid');
                        document.getElementById('passwordError').textContent = data.message;
                    } else {
                        alert('Login gagal: ' + (data.message || 'Terjadi kesalahan'));
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat melakukan login');
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Masuk';
            }
        });
    });
</script>
<?= $this->endSection() ?>