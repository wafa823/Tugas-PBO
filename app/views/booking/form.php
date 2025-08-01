<?php require_once '../app/views/layout/header.php'; ?>

<style>
    /* Font family */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap');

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
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        padding-top: 80px; /* Jarak dari header */
        overflow-y: auto; /* Scroll jika konten panjang */
        color: #e2e8f0;
    }

    .content-page-wrapper::before {
        content: '';
        position: fixed;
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

    /* Container untuk form dengan efek kaca */
    .form-container {
        width: 100%;
        max-width: 650px; /* Sedikit lebih lebar untuk form */
        margin: 2rem auto;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 24px;
        padding: 2.5rem;
        backdrop-filter: blur(20px);
    }
    
    /* === KODE BARU UNTUK HEADER FORM === */
    .form-header {
        display: flex;
        align-items: center;
        gap: 1rem; /* Jarak antara tombol dan judul */
        margin-bottom: 2rem;
    }
    
    .btn-back {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0; /* Mencegah tombol mengecil */
        width: 44px;
        height: 44px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 50%; /* Membuat tombol menjadi bulat */
        color: #e2e8f0;
        text-decoration: none;
        font-size: 1.5rem;
        transition: background-color 0.3s ease;
    }
    .btn-back:hover {
        background: rgba(255, 255, 255, 0.1);
    }

    .form-header h2 {
        font-size: 2.2rem;
        font-weight: 700;
        color: #fff;
        margin: 0; /* Menghapus margin bawaan h2 */
    }
    /* === AKHIR DARI KODE BARU === */

    
    /* Style untuk form elements */
    .form-group label {
        display: block;
        margin-bottom: 0.75rem;
        font-weight: 600;
        color: #e2e8f0;
    }

    .form-control {
        width: 100%;
        padding: 0.85rem 1rem;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.05);
        color: #e2e8f0;
        font-size: 1rem;
    }

    .form-control:focus {
        outline: none;
        border-color: rgba(99, 102, 241, 0.5);
    }

    .form-text {
        color: #94a3b8 !important;
    }
    
    .btn-success {
        background: #2ecc71;
        border: none;
        color: #fff;
        padding: 0.85rem 1.5rem;
        border-radius: 12px;
    }
    .btn-success:hover {
        background: #27ae60;
    }

</style>

<div class="content-page-wrapper">

    <div class="container">
        
        <div class="form-container">
            <div class="form-header">
                <a href="<?= BASE_URL ?>/camera/list" class="btn-back" title="Kembali ke Daftar Kamera">←</a>
                <h2><?= $title ?? 'Form Booking Kamera' ?></h2>
            </div>
        
            <?php if (isset($_SESSION['user'])): ?>
            <form id="bookingForm" action="<?= BASE_URL ?>/booking/proses" method="post">
                <input type="hidden" name="user_id" value="<?= $_SESSION['user']['id'] ?>">
        
                <div class="form-group">
                    <label for="camera_id">Pilih Kamera:</label>
                    <select name="camera_id" id="camera_id" class="form-control mb-3" required>
                        <option value="">-- Pilih Kamera --</option>
                        <?php foreach ($cameras as $camera): ?>
                            <?php if ($camera['status'] === 'available'): ?>
                                <option value="<?= $camera['id'] ?>" data-name="<?= htmlspecialchars($camera['name']) ?>">
                                    <?= htmlspecialchars($camera['name']) ?> - <?= substr($camera['specs'], 0, 50) ?>...
                                </option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                    <small class="form-text text-muted">Hanya kamera dengan status <strong>available</strong> yang bisa dipesan.</small>
                </div>
        
                <div class="form-group">
                    <label for="tanggal_mulai">Tanggal Mulai:</label>
                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control" required min="<?= date('Y-m-d') ?>">
                </div>
        
                <div class="form-group">
                    <label for="tanggal_selesai">Tanggal Selesai:</label>
                    <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control" required>
                </div>
        
                <input type="hidden" name="status" value="pending">
                <button type="button" class="btn btn-success mt-2" onclick="redirectToWhatsApp()">Lanjut Pembayaran via WhatsApp</button>
            </form>
            <?php else: ?>
                <div class="alert alert-info mt-3">
                    Silakan <a href="<?= BASE_URL ?>/auth/login" class="alert-link">login</a> terlebih dahulu untuk melakukan booking.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div style="height: 5rem;"></div>
</div>

<script>
document.getElementById('tanggal_mulai').addEventListener('change', function () {
    const endDate = document.getElementById('tanggal_selesai');
    endDate.min = this.value;

    if (endDate.value && endDate.value < this.value) {
        endDate.value = this.value;
    }
});

window.addEventListener('message', function (event) {
    if (event.origin !== window.location.origin) return;
    if (event.data.camera_id) {
        document.getElementById('camera_id').value = event.data.camera_id;
    }
}, false);

function redirectToWhatsApp() {
    const cameraSelect = document.getElementById('camera_id');
    const selectedCamera = cameraSelect.options[cameraSelect.selectedIndex];
    
    if (!cameraSelect.value) {
        alert('Mohon pilih kamera terlebih dahulu.');
        return;
    }
    const cameraName = selectedCamera.getAttribute('data-name');
    const tanggalMulai = document.getElementById('tanggal_mulai').value;
    const tanggalSelesai = document.getElementById('tanggal_selesai').value;

    if (!tanggalMulai || !tanggalSelesai) {
        alert('Mohon lengkapi tanggal mulai dan tanggal selesai booking.');
        return;
    }

    const pesan = `Halo Admin, saya ingin melakukan booking kamera:\n\n📸 Kamera: ${cameraName}\n📅 Tanggal Mulai: ${tanggalMulai}\n📅 Tanggal Selesai: ${tanggalSelesai}\n\nMohon informasikan langkah selanjutnya untuk pembayaran.`;
    const nomorWA = "6285229344524";
    const urlWA = `https://wa.me/${nomorWA}?text=${encodeURIComponent(pesan)}`;

    window.open(urlWA, '_blank');
}
</script>

<?php require_once '../app/views/layout/footer.php'; ?>