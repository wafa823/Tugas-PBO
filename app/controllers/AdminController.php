<?php

class AdminController extends Controller
{
    private $cameraModel;
    private $bookingModel;

    public function __construct()
    {
        // PERLINDUNGAN RUTE ADMIN
        // Mulai sesi jika belum ada
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Cek apakah user sudah login dan rolenya 'admin'
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            // Jika tidak, tendang ke halaman login
            header('Location: ' . BASE_URL . 'auth/login');
            exit;
        }

        // Load model yang dibutuhkan
        $this->cameraModel = $this->model('Camera');
        $this->bookingModel = $this->model('Booking');
    }

    // Halaman utama dashboard
    public function index()
    {
       $data = [
            'title'   => 'Manajemen Kamera',
            'cameras' => $this->cameraModel->getAll()
        ];
        $this->view('admin/kamera/index', $data);
    }

    // === CRUD KAMERA ===

    // Menampilkan daftar kamera (Read)
   

    // Menampilkan form tambah kamera
    public function createKamera()
    {
        $data = [
            'title' => 'Tambah Kamera Baru'
        ];
        $this->view('admin/kamera/create', $data);
    }

    // Menyimpan data kamera baru (Create)
    public function storeKamera()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Logika untuk upload gambar
            $gambar = $this->uploadGambar();
            if (!$gambar) {
                // Handle jika upload gagal
                // Anda bisa menambahkan flash message di sini
                header('Location: ' . BASE_URL . 'admin/createKamera');
                exit;
            }

            $data = [
                'name' => $_POST['name'],
                'specs' => $_POST['specs'],
                'price_per_day' => $_POST['price_per_day'],
                'description' => $_POST['description'],
                'gambar' => $gambar
            ];

            if ($this->cameraModel->create($data)) {
                header('Location: ' . BASE_URL . 'admin/kamera');
            } else {
                // Handle kegagalan
            }
        }
    }

    // Menampilkan form edit kamera
    public function editKamera($id)
    {
        $data = [
            'title'  => 'Edit Kamera',
            'camera' => $this->cameraModel->getById($id)
        ];
        $this->view('admin/kamera/edit', $data);
    }

    // Memperbarui data kamera (Update)
    public function updateKamera($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $gambarLama = $_POST['gambar_lama'];
            $gambar = ($_FILES['gambar']['error'] === 4) ? $gambarLama : $this->uploadGambar();

            $data = [
                'id' => $id,
                'name' => $_POST['name'],
                'specs' => $_POST['specs'],
                'price_per_day' => $_POST['price_per_day'],
                'status' => $_POST['status'],
                'description' => $_POST['description'],
                'gambar' => $gambar
            ];
            
            if ($this->cameraModel->update($data)) {
                header('Location: ' . BASE_URL . 'admin/kamera');
            } else {
                // Handle kegagalan
            }
        }
    }
    
    // Menghapus kamera (Delete)
    public function deleteKamera($id)
    {
        if ($this->cameraModel->delete($id)) {
            header('Location: ' . BASE_URL . 'admin/kamera');
        } else {
            // Handle kegagalan
        }
    }

    // === MANAJEMEN BOOKING ===
    public function booking()
    {
        $data = [
            'title' => 'Manajemen Booking',
            'bookings' => $this->bookingModel->getAll()
        ];
        $this->view('admin/booking/index', $data);
    }

    public function updateBooking($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $status = $_POST['status'];
            if ($this->bookingModel->updateStatus($id, $status)) {
                header('Location: ' . BASE_URL . 'admin/booking');
            }
        }
    }

    // Helper function untuk upload gambar
    private function uploadGambar()
    {
        $namaFile = $_FILES['gambar']['name'];
        $ukuranFile = $_FILES['gambar']['size'];
        $error = $_FILES['gambar']['error'];
        $tmpName = $_FILES['gambar']['tmp_name'];

        // Cek apakah tidak ada gambar yang diupload
        if ($error === 4) return null;

        // Cek ekstensi
        $ekstensiValid = ['jpg', 'jpeg', 'png'];
        $ekstensiGambar = explode('.', $namaFile);
        $ekstensiGambar = strtolower(end($ekstensiGambar));
        if (!in_array($ekstensiGambar, $ekstensiValid)) return false;

        // Generate nama file unik
        $namaFileBaru = uniqid() . '.' . $ekstensiGambar;

        // Pindahkan file
        move_uploaded_file($tmpName, 'assets/images/cameras/' . $namaFileBaru);
        return $namaFileBaru;
    }
}