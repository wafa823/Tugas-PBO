<?php require_once '../app/views/layout/header.php'; ?>

<style>
    /* Mengimpor font Poppins yang modern dan mudah dibaca */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    * {
        box-sizing: border-box;
    }

    /* Wrapper untuk konten halaman dengan background modern */
    .content-page-wrapper {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: #0a0a0f;
        z-index: 998; /* Di bawah header */
        font-family: 'Poppins', sans-serif; /* Menggunakan font Poppins */
        padding-top: 80px; /* Jarak dari header */
        overflow-y: auto; /* Scroll jika konten panjang */
    }

    .content-page-wrapper::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: 
            radial-gradient(circle at 20% 50%, rgba(99, 102, 241, 0.1) 0%, transparent 40%),
            radial-gradient(circle at 80% 20%, rgba(245, 158, 11, 0.08) 0%, transparent 40%),
            radial-gradient(circle at 50% 80%, rgba(236, 72, 153, 0.08) 0%, transparent 40%);
        animation: backgroundFloat 20s ease-in-out infinite;
        z-index: -1;
    }

    @keyframes backgroundFloat {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    .container {
        color: #e2e8f0;
    }

    .container h1 {
        font-size: 2.8rem;
        font-weight: 800;
        text-align: center;
        margin-bottom: 0.5rem;
        color: #fff;
        background: linear-gradient(135deg, #ffffff 0%, #a78bfa 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .container > p {
        text-align: center;
        color: #a0aec0; /* Warna subjudul yang lebih netral */
        margin-bottom: 3rem;
        font-size: 1.1rem;
    }

    /* Gaya Kartu Utama */
    .card {
        background: rgba(22, 22, 38, 0.5);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        display: flex;
        flex-direction: column;
    }
    .card:hover {
        transform: translateY(-5px);
    }
    .card-body {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        padding: 1.5rem; /* Menambahkan padding default ke card-body */
    }

    .card-title {
        color: #ffffff;
        font-weight: 600;
        font-size: 1.3rem;
    }

    .card-text {
        color: #cbd5e1;
        font-size: 0.95rem;
        line-height: 1.5;
        font-weight: 400;
        flex-grow: 1;
    }

    .specs {
        margin: 1rem 0;
        font-size: 0.9rem;
        color: #b0bec5;
        border-left: 3px solid #8b5cf6;
        padding-left: 1rem;
        background-color: rgba(0,0,0,0.1);
        border-radius: 4px;
        padding-top: 0.5rem;
        padding-bottom: 0.5rem;
    }
    
    .specs p {
        margin-bottom: 0.25rem;
    }

    .specs strong {
        color: #e2e8f0;
    }
    
    .card-price {
        font-size: 1.2rem;
        font-weight: 500;
        color: #c4b5fd;
        margin-top: 1rem;
    }

    .card-price strong {
        font-weight: 400;
        color: #a0aec0;
    }
    
    .badge {
        font-weight: 500;
        /* Style lain untuk badge bisa ditambahkan dari file CSS utama Anda */
    }
</style>

<div class="content-page-wrapper">

    <div class="container">
        <h1>Daftar Kamera</h1>
        <p>Pilih kamera terbaik untuk kebutuhan Anda.</p>
        
        <div class="card-grid">

            <?php if (!empty($cameras)): ?>
                <?php foreach ($cameras as $camera): ?>
                    <div class="card">
                        <img src="<?= BASE_URL; ?>/assets/images/cameras/<?= htmlspecialchars($camera['image']); ?>" alt="<?= htmlspecialchars($camera['name']); ?>" class="card-img">
                        <div class="card-body">
                            <h3 class="card-title"><?= htmlspecialchars($camera['name']); ?></h3>
                            
                            <div class="specs">
                               <p><?= nl2br(htmlspecialchars($camera['specs'])); ?></p>
                            </div>

                            <p class="card-text"><?= htmlspecialchars($camera['description']); ?></p>
                            
                            <p class="card-price">
                                <strong>Harga Sewa:</strong> 
                                Rp <?= number_format($camera['price_per_day'], 0, ',', '.'); ?> / hari
                            </p>

                            <div>
                                <span class="badge badge-<?= strtolower($camera['status']); ?>">
                                    <?= htmlspecialchars($camera['status']); ?>
                                </span>
                            </div>
                        </div>
                        <div style="padding: 0 1.5rem 1.5rem;">
                            <?php if (strtolower($camera['status']) == 'available'): ?>
                                <a href="<?= BASE_URL; ?>/booking/form/<?= $camera['id']; ?>" class="btn btn-primary" style="width: 100%;">Sewa Sekarang</a>
                            <?php else: ?>
                                <button class="btn btn-secondary" style="width: 100%;" disabled><?= htmlspecialchars(ucfirst($camera['status'])); ?></button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center" style="grid-column: 1 / -1; color: #a0aec0;">Belum ada data kamera yang bisa ditampilkan.</p>
            <?php endif; ?>

            </div>
    </div>
    <div style="height: 5rem;"></div>
</div>

<script>
// Fungsi JavaScript Anda tetap sama
function selectCamera(cameraId) {
    if (window.opener) {
        window.opener.postMessage({
            camera_id: cameraId
        }, window.location.origin);
        window.close();
    }
}
</script>

<?php require_once '../app/views/layout/footer.php'; ?>