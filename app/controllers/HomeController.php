<?php

class HomeController extends Controller
{
    public function index()
    {
        // Ambil data kamera dari model
        $cameraModel = $this->model('Camera');
        $cameras = $cameraModel->getAll();

        // Kirim ke view
        $this->view('home/index', [
            'title' => 'Beranda',
            'cameras' => $cameras
        ]);
    }

    public function dashboard()
    {
        session_start();

        if (!isset($_SESSION['user'])) {
            header("Location: " . BASE_URL . "auth/login");
            exit;
        }

        $user = $_SESSION['user'];
        $message = "Selamat datang kembali, " . htmlspecialchars($user['name']);

        $this->view('home/dashboard', [
            'title' => 'Dashboard',
            'user' => $user,
            'message' => $message
        ]);
    }
}
