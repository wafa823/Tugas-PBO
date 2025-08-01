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
        margin-bottom: 0.5rem;
        letter-spacing: -0.02em;
    }
    
    .elegant-subtitle {
        color: #64ffda;
        font-weight: 400;
        font-size: 1.1rem;
        margin-bottom: 3rem;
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
    }
    
    .elegant-input:focus {
        outline: none;
        border-color: #64ffda;
        box-shadow: 0 0 0 3px rgba(100, 255, 218, 0.1);
        background: rgba(255, 255, 255, 0.08);
    }
    
    .elegant-textarea {
        resize: vertical;
        min-height: 100px;
    }
    
    .image-preview {
        margin: 1rem 0;
        text-align: center;
    }
    
    .current-image {
        border-radius: 12px;
        border: 2px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s ease;
    }
    
    .current-image:hover {
        transform: scale(1.05);
    }
    
    .file-input-wrapper {
        position: relative;
        overflow: hidden;
        display: inline-block;
        width: 100%;
    }
    
    .file-input-custom {
        padding: 0.75rem 1rem;
        background: rgba(100, 255, 218, 0.1);
        border: 1px dashed rgba(100, 255, 218, 0.3);
        border-radius: 8px;
        color: #64ffda;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .file-input-custom:hover {
        background: rgba(100, 255, 218, 0.15);
        border-color: rgba(100, 255, 218, 0.5);
    }
    
    .file-input-hidden {
        position: absolute;
        left: -9999px;
        opacity: 0;
    }
    
    .status-select {
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2364ffda' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6,9 12,15 18,9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 16px;
        padding-right: 3rem;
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
    }
    
    @media (max-width: 768px) {
        .elegant-container {
            padding: 1rem;
        }
        
        .elegant-form {
            padding: 1.5rem;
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
    <h1 class="elegant-title">Edit Kamera</h1>
    <div class="elegant-subtitle"><?= htmlspecialchars($camera['name']); ?></div>

    <form class="elegant-form" action="<?= BASE_URL ?>/admin/updateKamera/<?= $camera['id']; ?>" method="post" enctype="multipart/form-data">
        
        <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars($camera['image']); ?>">

        <div class="form-section">
            <label for="name" class="elegant-label">Nama Kamera</label>
            <input type="text" id="name" name="name" class="elegant-input" value="<?= htmlspecialchars($camera['name']); ?>" required>
        </div>

        <div class="form-section">
            <label for="description" class="elegant-label">Deskripsi</label>
            <textarea id="description" name="description" class="elegant-input elegant-textarea"><?= htmlspecialchars($camera['description']); ?></textarea>
        </div>

        <div class="form-section">
            <label for="specs" class="elegant-label">Spesifikasi</label>
            <textarea id="specs" name="specs" class="elegant-input elegant-textarea" required><?= htmlspecialchars($camera['specs']); ?></textarea>
        </div>

        <div class="form-section">
            <label for="price_per_day" class="elegant-label">Harga Sewa / Hari</label>
            <input type="number" id="price_per_day" name="price_per_day" class="elegant-input" value="<?= htmlspecialchars($camera['price_per_day']); ?>" required>
        </div>

        <div class="form-section">
            <label for="status" class="elegant-label">Status</label>
            <select id="status" name="status" class="elegant-input status-select">
                <option value="available" <?= $camera['status'] == 'available' ? 'selected' : ''; ?>>Available</option>
                <option value="booked" <?= $camera['status'] == 'booked' ? 'selected' : ''; ?>>Booked</option>
                <option value="maintenance" <?= $camera['status'] == 'maintenance' ? 'selected' : ''; ?>>Maintenance</option>
            </select>
        </div>

        <div class="form-section">
            <label class="elegant-label">Gambar Saat Ini</label>
            <div class="image-preview">
                <img src="<?= BASE_URL; ?>/assets/images/cameras/<?= htmlspecialchars($camera['image']); ?>" alt="Gambar Saat Ini" width="200" class="current-image">
            </div>
        </div>

        <div class="form-section">
            <label for="gambar" class="elegant-label">Ganti Gambar</label>
            <div class="file-input-wrapper">
                <input type="file" id="gambar" name="gambar" class="file-input-hidden">
                <div class="file-input-custom" onclick="document.getElementById('gambar').click()">
                    📁 Pilih gambar baru atau biarkan kosong
                </div>
            </div>
        </div>

        <div class="divider"></div>

        <div class="action-buttons">
            <a href="<?= BASE_URL ?>/admin/kamera" class="btn-elegant btn-secondary-elegant">Batal</a>
            <button type="submit" class="btn-elegant btn-primary-elegant">✓ Update Kamera</button>
        </div>
    </form>
</div>

<script>
document.getElementById('gambar').addEventListener('change', function(e) {
    const fileName = e.target.files[0]?.name;
    const customInput = document.querySelector('.file-input-custom');
    if (fileName) {
        customInput.innerHTML = `📁 ${fileName}`;
        customInput.style.color = '#64ffda';
    }
});
</script>

<?php require_once '../app/views/layout/admin_footer.php'; ?>