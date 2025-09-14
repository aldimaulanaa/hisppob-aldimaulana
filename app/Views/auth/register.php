<?= $this->extend('templates/header') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center align-items-center min-vh-100">
    <div class="col-md-6">
        <div class="card p-4">
            <div class="text-center mb-4">
                <h2 class="text-primary fw-bold">SIMS PPOB</h2>
                <h4 class="text-center mb-4">Lengkapi data untuk membuat akun</h4>
            </div>
            
            <form id="registerForm">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                            <div class="invalid-feedback" id="emailError"></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="first_name" class="form-label">Nama Depan</label>
                            <input type="text" class="form-control" id="first_name" name="first_name" required>
                            <div class="invalid-feedback" id="firstNameError"></div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="last_name" class="form-label">Nama Belakang</label>
                            <input type="text" class="form-control" id="last_name" name="last_name" required>
                            <div class="invalid-feedback" id="lastNameError"></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="password" class="form-label">Kata Sandi</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                            <div class="invalid-feedback" id="passwordError"></div>
                        </div>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label for="confirm_password" class="form-label">Konfirmasi Kata Sandi</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                    <div class="invalid-feedback" id="confirmPasswordError"></div>
                </div>
                
                <button type="submit" class="btn btn-primary w-100 mb-3">Registrasi</button>
                <p class="text-center">Sudah punya akun? <a href="<?= base_url('/login') ?>">Login di sini</a></p>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const registerForm = document.getElementById('registerForm');
        
        registerForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const submitBtn = registerForm.querySelector('button[type="submit"]');
            
            // Reset error states
            const errorElements = document.querySelectorAll('.is-invalid, .invalid-feedback');
            errorElements.forEach(el => {
                el.classList.remove('is-invalid');
                el.textContent = '';
            });
            
            submitBtn.disabled = true;
            submitBtn.textContent = 'Memproses...';
            
            try {
                const formData = new FormData(registerForm);
                const response = await fetch('<?= base_url('/register/process') ?>', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                
                const data = await response.json();
                
                if (data.status === 201) {
                    alert('Registrasi berhasil! Silakan login.');
                    window.location.href = '<?= base_url('/login') ?>';
                } else {
                    // Handle validation errors
                    if (data.errors) {
                        Object.keys(data.errors).forEach(field => {
                            const input = document.getElementById(field);
                            const errorElement = document.getElementById(field + 'Error');
                            if (input && errorElement) {
                                input.classList.add('is-invalid');
                                errorElement.textContent = data.errors[field];
                            }
                        });
                    } else {
                        alert('Registrasi gagal: ' + (data.message || 'Terjadi kesalahan'));
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat melakukan registrasi');
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Registrasi';
            }
        });
    });
</script>
<?= $this->endSection() ?>