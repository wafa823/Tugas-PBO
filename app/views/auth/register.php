<?php require_once '../app/views/layout/header.php'; ?>

<style>
    /* Font family */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap');

    * {
        box-sizing: border-box;
    }

    /* Wrapper untuk menengahkan form di halaman */
    .register-page-wrapper {
        position: fixed; /* Tetap di posisi layar */
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: #0a0a0f;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 998; /* Lebih rendah dari z-index header */
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        padding: 1rem 0; /* Memberi padding jika konten terlalu panjang di layar kecil */
        overflow-y: auto; /* Memungkinkan scroll jika form lebih tinggi dari layar */
    }

    /* Latar Belakang Animasi, sekarang menargetkan wrapper */
    .register-page-wrapper::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: 
            radial-gradient(circle at 20% 50%, rgba(99, 102, 241, 0.15) 0%, transparent 50%),
            radial-gradient(circle at 80% 20%, rgba(245, 158, 11, 0.1) 0%, transparent 50%),
            radial-gradient(circle at 40% 80%, rgba(236, 72, 153, 0.1) 0%, transparent 50%);
        animation: backgroundFloat 20s ease-in-out infinite;
        z-index: -1;
    }

    @keyframes backgroundFloat {
        0%, 100% { transform: scale(1) rotate(0deg); opacity: 0.7; }
        33% { transform: scale(1.1) rotate(1deg); opacity: 0.9; }
        66% { transform: scale(0.9) rotate(-1deg); opacity: 0.8; }
    }

    .form-container {
        width: 100%;
        max-width: 480px;
        margin: 2rem;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 24px;
        padding: 3rem 2.5rem;
        backdrop-filter: blur(20px);
        animation: fadeInUp 0.5s ease-out;
        box-shadow: 
            0 25px 50px rgba(0, 0, 0, 0.3),
            0 0 0 1px rgba(99, 102, 241, 0.1),
            inset 0 1px 0 rgba(255, 255, 255, 0.1);
        color: #e2e8f0;
    }

    .form-container h2 {
        font-size: 2.5rem;
        font-weight: 800;
        text-align: center;
        margin-bottom: 0.5rem;
        background: linear-gradient(135deg, #ffffff 0%, #a78bfa 50%, #ec4899 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .form-container .subtitle {
        text-align: center;
        color: #94a3b8;
        margin-bottom: 2rem;
        font-size: 1.1rem;
    }

    .form-container .form-group {
        margin-bottom: 1.5rem;
        position: relative;
    }

    .form-container label {
        display: block;
        margin-bottom: 0.75rem;
        font-weight: 600;
        color: #e2e8f0;
    }

    .form-container .form-control {
        width: 100%;
        padding: 120 1.25rem;
        padding-left: 3rem;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.05);
        color: #e2e8f0;
        font-size: 1rem;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
    }
    
    .form-container .form-control:focus {
        outline: none;
        border-color: rgba(99, 102, 241, 0.5);
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        transform: translateY(-2px);
    }
    
    .form-container .input-icon {
        position: absolute;
        left: 1.25rem;
        top: 55%;
        transform: translateY(-50%);
        color: #94a3b8;
        pointer-events: none;
    }

    .form-container .password-toggle-icon {
        position: absolute;
        right: 1.25rem;
        top: 55%;
        transform: translateY(-50%);
        color: #94a3b8;
        cursor: pointer;
    }
    
    .form-container .btn-primary {
        width: 100%;
        padding: 120 px0;
        border: none;
        border-radius: 16px;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .form-container .alert-danger {
        padding: 1rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        background: rgba(239, 68, 68, 0.15);
        color: #fca5a5;
        border: 1px solid rgba(239, 68, 68, 0.3);
        text-align: center;
    }

    .form-container .auth-link {
        text-align: center;
        margin-top: 1.5rem;
        color: #94a3b8;
    }

    .form-container .auth-link a {
        color: #a78bfa;
        text-decoration: none;
        font-weight: 600;
    }

    .form-container .login-icon::before {
        content: '📝'; /* Ikon untuk register */
        font-size: 3rem;
        display: block;
        text-align: center;
        margin-bottom: 1rem;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="register-page-wrapper">

    <div class="form-container">
        <div class="login-icon"></div>
        
        <h2>Buat Akun Baru</h2>
        <p class="subtitle">Mulai petualangan Anda bersama kami</p>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="post" action="<?= BASE_URL ?>/auth/register" id="registerForm">
            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <i class="fas fa-user input-icon"></i>
                <input type="text" id="name" name="name" class="form-control" placeholder="Masukkan nama lengkap" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <i class="fas fa-envelope input-icon"></i>
                <input type="email" id="email" name="email" class="form-control" placeholder="Masukkan email valid" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <i class="fas fa-lock input-icon"></i>
                <input type="password" id="password" name="password" class="form-control" placeholder="Buat password Anda" required>
                <i class="fas fa-eye password-toggle-icon" id="password-toggle"></i>
            </div>
            <button type="submit" class="btn btn-primary">Daftar</button>
        </form>

        <p class="auth-link">
            Sudah punya akun? <a href="<?= BASE_URL ?>/auth/login">Login di sini</a>
        </p>
    </div>

    <div id="loadingOverlay" style="position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(10,10,15,0.8); z-index:9999; display:none; align-items:center; justify-content:center;">
        <div style="width: 50px; height: 50px; border: 3px solid rgba(99, 102, 241, 0.3); border-top-color: #6366f1; border-radius: 50%; animation: spin 1s linear infinite;"></div>
    </div>
    <style>@keyframes spin { to { transform: rotate(360deg); } }</style>

</div>

<script>
    // Fungsionalitas loading overlay saat submit
    document.getElementById('registerForm').addEventListener('submit', function() {
        document.getElementById('loadingOverlay').style.display = 'flex';
    });

    // Fungsionalitas untuk tombol lihat/sembunyikan password
    const passwordInput = document.getElementById('password');
    const toggleButton = document.getElementById('password-toggle');

    if (toggleButton) {
        toggleButton.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    }
</script>

<?php require_once '../app/views/layout/footer.php'; ?>