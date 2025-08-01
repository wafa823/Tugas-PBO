<?php

class BookingController extends Controller
{
    private $bookingModel;
    private $cameraModel;

    public function __construct()
    {
        $this->bookingModel = $this->model('Booking');
        $this->cameraModel = $this->model('Camera');
    }

    // Default → redirect ke form
    public function index()
    {
        header("Location: " . BASE_URL . "booking/form");
        exit;
    }

    // Menampilkan form booking
    public function form()
    {
        session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: " . BASE_URL . "auth/login");
            exit;
        }

        $cameras = $this->cameraModel->getAll();

        $this->view('booking/form', [
            'title'   => 'Form Booking Kamera',
            'cameras' => $cameras
        ]);
    }

    // Memproses data dari form booking
    public function proses()
    {
        session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: " . BASE_URL . "auth/login");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user_id    = $_SESSION['user']['id'];
            $camera_id  = $_POST['camera_id'] ?? null;
            $start_date = $_POST['tanggal_mulai'] ?? null;
            $end_date   = $_POST['tanggal_selesai'] ?? null;

            // Validasi sederhana
            if (!$camera_id || !$start_date || !$end_date) {
                echo "<p style='color:red;'>Semua kolom wajib diisi.</p>";
                exit;
            }

            if ($start_date > $end_date) {
                echo "<p style='color:red;'>Tanggal mulai tidak boleh setelah tanggal selesai.</p>";
                exit;
            }

            $data = [
                'user_id'    => $user_id,
                'camera_id'  => $camera_id,
                'start_date' => $start_date,
                'end_date'   => $end_date,
                'status'     => 'pending'
            ];

            $success = $this->bookingModel->create($data);

            if ($success) {
                // Ubah status kamera menjadi 'booked'
                $this->cameraModel->updateStatus($camera_id, 'booked');

                header("Location: " . BASE_URL . "booking/sukses");
                exit;
            } else {
                echo "<p style='color:red;'>Gagal menyimpan data booking.</p>";
            }
        }
    }

    // Halaman setelah booking sukses
    public function sukses()
    {
        $this->view('booking/success', [
            'title' => 'Booking Berhasil'
        ]);
    }

    // Daftar booking milik user yang sedang login
    public function list()
    {
        session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: " . BASE_URL . "auth/login");
            exit;
        }

        $user_id = $_SESSION['user']['id'];
        $bookings = $this->bookingModel->getByUser($user_id);

        $this->view('booking/list', [
            'title'    => 'Daftar Booking Saya',
            'bookings' => $bookings
        ]);
    }
}
