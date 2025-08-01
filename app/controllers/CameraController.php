<?php

class CameraController extends Controller
{
    private $cameraModel;

    public function __construct()
    {
        $this->cameraModel = $this->model('Camera');
    }

    // Menampilkan semua kamera
    public function index()
    {
        $cameras = $this->cameraModel->getAll();

        $this->view('camera/list', [
            'title'   => 'Daftar Kamera',
            'cameras' => $cameras
        ]);
    }

    // Menampilkan detail kamera berdasarkan ID
    public function detail($id = null)
    {
        if (!$id || !is_numeric($id)) {
            $this->view('errors/404');
            return;
        }

        $camera = $this->cameraModel->getById($id);

        if (!$camera) {
            $this->view('errors/404');
            return;
        }

        $this->view('camera/detail', [
            'title'  => 'Detail Kamera',
            'camera' => $camera
        ]);
    }
}
