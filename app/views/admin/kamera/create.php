<?php require_once '../app/views/layout/admin_header.php'; ?>

<style>
    .elegant-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 2rem;
    }
    
    .elegant-title {
        font-size: 2.5rem;
        font-weight: 300;
        color: #ffffff;
        margin-bottom: 3rem;
        letter-spacing: -0.02em;
        text-align: center;
    }
    
    .elegant-form {
        background: rgba(20, 20, 30, 0.8);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        padding: 2.5rem;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
    }
    
    .form-section {
        margin-bottom: 2rem;
    }
    
    .elegant-label {
        display: block;
        color: #ffffff;
        font-weight: 500;
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .elegant-input {
        width: 100%;
        padding: 0.75rem 1rem;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        color: #ffffff;
        font-size: 1rem;
        transition: all 0.3s ease;
        box-sizing: border-box;
    }
    
    .elegant-input:focus {
        outline: none;
        border-color: #64ffda;
        box-shadow: 0 0 0 3px rgba(100, 255, 218, 0.1);
        background: rgba(255, 255, 255, 0.08);
    }
    
    .elegant-textarea {
        resize: vertical;
        min-height: 120px;
    }
    
    .file-input-wrapper {
        position: relative;
        overflow: hidden;
        display: inline-block;
        width: 100%;
    }
    
    .file-input-custom {
        padding: 1rem;
        background: rgba(100, 255, 218, 0.1);
        border: 2px dashed rgba(100, 255, 218, 0.3);
        border-radius: 8px;
        color: #64ffda;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 1rem;
    }
    
    .file-input-custom:hover {
        background: rgba(100, 255, 218, 0.15);
        border-color: rgba(100, 255, 218, 0.5);
        transform: translateY(-2px);
    }
    
    .file-input-hidden {
        position: absolute;
        left: -9999px;
        opacity: 0;
    }
    
    .divider {
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
        margin: 2rem 0;
    }
    
    .action-buttons {
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
        margin-top: 2rem;
    }
    
    .btn-elegant {
        padding: 0.75rem 2rem;
        border: none;
        border-radius: 8px;
        font-weight: 500;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .btn-primary-elegant {
        background: linear-gradient(135deg, #64ffda, #4fd1c7);
        color: #0a0a0a;
    }
    
    .btn-primary-elegant:hover {
        background: linear-gradient(135deg, #4fd1c7, #64ffda);
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(100, 255, 218, 0.3);
    }
    
    .btn-secondary-elegant {
        background: rgba(255, 255, 255, 0.1);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .btn-secondary-elegant:hover {
        background: rgba(255, 255, 255, 0.15);
        transform: translateY(-2px);
        color: #ffffff;
        text-decoration: none;
    }
    
    .file-preview {
        margin-top: 0.5rem;
        font-size: 0.9rem;
        color: #64ffda;
    }
    
    @media (max-width: 768px) {
        .elegant-container {
            padding: 1rem;
        }
        
        .elegant-form {
            padding: 1.5rem;
        }
        
        .elegant-title {
            font-size: 2rem;
        }
        
        .action-buttons {
            flex-direction: column;
        }
        
        .btn-elegant {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="elegant-container">
    <h1 class="elegant-title"><?= $title; ?></h1>

    <form class="elegant-form" action="<?= BASE_URL ?>/admin/storeKamera" method="post" enctype="multipart/form-data">
        
        <div class="form-section">
            <label for="name" class="elegant-label">Nama Kamera</label>
            <input type="text" name="name" id="name" class="elegant-input" required>
        </div>

        <div class="form-section">
            <label for="specs" class="elegant-label">Merek</label>
            <input type="text" name="specs" id="specs" class="elegant-input" required>
        </div>

        <div class="form-section">
            <label for="price_per_day" class="elegant-label">Harga Sewa / Hari</label>
            <input type="number" name="price_per_day" id="price_per_day" class="elegant-input" required>
        </div>

        <div class="form-section">
            <label for="deskripsi" class="elegant-label">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" class="elegant-input elegant-textarea" rows="4"></textarea>
        </div>

        <div class="form-section">
            <label for="gambar" class="elegant-label">Gambar Kamera</label>
            <div class="file-input-wrapper">
                <input type="file" name="gambar" id="gambar" class="file-input-hidden" required>
                <div class="file-input-custom" onclick="document.getElementById('gambar').click()">
                    📸 Pilih gambar kamera
                </div>
                <div class="file-preview" id="file-preview"></div>
            </div>
        </div>

        <div class="divider"></div>

        <div class="action-buttons">
            <a href="<?= BASE_URL ?>/admin/kamera" class="btn-elegant btn-secondary-elegant">Batal</a>
            <button type="submit" class="btn-elegant btn-primary-elegant">✓ Simpan</button>
        </div>
    </form>
</div>

<script>
document.getElementById('gambar').addEventListener('change', function(e) {
    const fileName = e.target.files[0]?.name;
    const filePreview = document.getElementById('file-preview');
    const customInput = document.querySelector('.file-input-custom');
    
    if (fileName) {
        customInput.innerHTML = `📸 ${fileName}`;
        customInput.style.borderColor = 'rgba(100, 255, 218, 0.6)';
        customInput.style.background = 'rgba(100, 255, 218, 0.15)';
        filePreview.innerHTML = '✓ File siap diupload';
    } else {
        customInput.innerHTML = '📸 Pilih gambar kamera';
        customInput.style.borderColor = 'rgba(100, 255, 218, 0.3)';
        customInput.style.background = 'rgba(100, 255, 218, 0.1)';
        filePreview.innerHTML = '';
    }
});
</script>

<?php require_once '../app/views/layout/admin_footer.php'; ?>