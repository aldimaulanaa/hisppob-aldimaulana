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