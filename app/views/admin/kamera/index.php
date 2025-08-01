<?php require_once '../app/views/layout/admin_header.php'; ?>

<style>
    .elegant-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 2rem;
    }
    
    .elegant-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }
    
    .elegant-title {
        font-size: 2.5rem;
        font-weight: 300;
        color: #ffffff;
        margin: 0;
        letter-spacing: -0.02em;
    }
    
    .btn-add-camera {
        background: linear-gradient(135deg, #64ffda, #4fd1c7);
        color: #0a0a0a;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 500;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
    }
    
    .btn-add-camera:hover {
        background: linear-gradient(135deg, #4fd1c7, #64ffda);
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(100, 255, 218, 0.3);
        color: #0a0a0a;
        text-decoration: none;
    }
    
    .elegant-table-container {
        background: rgba(20, 20, 30, 0.8);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        overflow: hidden;
    }
    
    .elegant-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }
    
    .elegant-table thead th {
        background: rgba(100, 255, 218, 0.1);
        color: #64ffda;
        padding: 1rem;
        text-align: left;
        font-weight: 500;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid rgba(100, 255, 218, 0.2);
    }
    
    .elegant-table tbody tr {
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.3s ease;
    }
    
    .elegant-table tbody tr:hover {
        background: rgba(255, 255, 255, 0.05);
    }
    
    .elegant-table tbody td {
        padding: 1rem;
        color: #ffffff;
        vertical-align: middle;
    }
    
    .table-actions {
        display: flex;
        gap: 0.5rem;
    }
    
    .camera-image {
        width: 100px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
        border: 2px solid rgba(255, 255, 255, 0.1);
        transition: all 0.3s ease;
    }
    
    .camera-image:hover {
        transform: scale(1.1);
        border-color: rgba(100, 255, 218, 0.3);
    }
    
    .camera-name {
        font-weight: 500;
        color: #ffffff;
        font-size: 1rem;
    }
    
    .camera-specs {
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.85rem;
        line-height: 1.4;
    }
    
    .status-badge {
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .badge-available { 
        background: rgba(40, 167, 69, 0.2);
        color: #28a745;
        border: 1px solid rgba(40, 167, 69, 0.3);
    }
    
    .badge-booked { 
        background: rgba(108, 117, 125, 0.2);
        color: #6c757d;
        border: 1px solid rgba(108, 117, 125, 0.3);
    }
    
    .badge-maintenance { 
        background: rgba(255, 193, 7, 0.2);
        color: #ffc107;
        border: 1px solid rgba(255, 193, 7, 0.3);
    }
    
    .action-btn {
        padding: 0.5rem;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
    }
    
    .btn-edit {
        background: rgba(255, 193, 7, 0.2);
        color: #ffc107;
        border: 1px solid rgba(255, 193, 7, 0.3);
    }
    
    .btn-edit:hover {
        background: rgba(255, 193, 7, 0.3);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 193, 7, 0.3);
    }
    
    .btn-delete {
        background: rgba(220, 53, 69, 0.2);
        color: #dc3545;
        border: 1px solid rgba(220, 53, 69, 0.3);
    }
    
    .btn-delete:hover {
        background: rgba(220, 53, 69, 0.3);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
    }
    
    .empty-state {
        text-align: center;
        padding: 3rem;
        color: rgba(255, 255, 255, 0.6);
    }
    
    .empty-state-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.3;
    }
    
    .table-responsive {
        overflow-x: auto;
    }
    
    @media (max-width: 768px) {
        .elegant-container {
            padding: 1rem;
        }
        
        .elegant-header {
            flex-direction: column;
            gap: 1rem;
            align-items: flex-start;
        }
        
        .elegant-title {
            font-size: 2rem;
        }
        
        .btn-add-camera {
            width: 100%;
            justify-content: center;
        }
        
        .elegant-table-container {
            padding: 1rem;
        }
        
        .elegant-table thead th,
        .elegant-table tbody td {
            padding: 0.75rem 0.5rem;
        }
        
        .camera-image {
            width: 80px;
            height: 48px;
        }
    }
</style>

<div class="elegant-container">
    <div class="elegant-header">
        <h1 class="elegant-title"><?= $title; ?></h1>
        <a href="<?= BASE_URL ?>/admin/createKamera" class="btn-add-camera">
            <i class="fas fa-plus"></i> Tambah Kamera Baru
        </a>
    </div>

    <div class="elegant-table-container">
        <div class="table-responsive">
            <table class="elegant-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Gambar</th>
                        <th>Kamera</th>
                        <th>Spesifikasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($cameras)): ?>
                        <?php $no = 1; foreach ($cameras as $camera): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td>
                                <img src="<?= BASE_URL; ?>assets/images/cameras/<?= htmlspecialchars($camera['image']); ?>" alt="Gambar Kamera" class="camera-image">
                            </td>
                            <td>
                                <div class="camera-name"><?= htmlspecialchars($camera['name']); ?></div>
                            </td>
                            <td>
                                <div class="camera-specs"><?= htmlspecialchars($camera['specs']); ?></div>
                            </td>
                            <td>
                                <span class="status-badge badge-<?= strtolower($camera['status']); ?>">
                                    <?= htmlspecialchars(ucfirst($camera['status'])); ?>
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="<?= BASE_URL ?>/admin/editKamera/<?= $camera['id']; ?>" class="action-btn btn-edit" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="<?= BASE_URL ?>/admin/deleteKamera/<?= $camera['id']; ?>" method="post" style="display: inline;">
                                        <button type="submit" class="action-btn btn-delete" onclick="return confirm('Anda yakin ingin menghapus kamera ini?');" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="empty-state">
                                <div class="empty-state-icon">📷</div>
                                <p class="mb-0">Belum ada data kamera. Silakan tambahkan kamera baru.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../app/views/layout/admin_footer.php'; ?>