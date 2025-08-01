<?php

class AuthController extends Controller
{
   
 public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $userModel = $this->model('User');
            $email = $_POST['email'];
            $password = $_POST['password'];
            $user = $userModel->login($email, $password);

            if ($user) {
                session_start();
                $_SESSION['user'] = $user;
                if (isset($user['role']) && $user['role'] === 'admin') {
                    header("Location: " . BASE_URL . "admin");
                } else {
                    header("Location: " . BASE_URL . "home");
                }
                exit;
            } else {
                $data['error'] = "Email atau password salah.";
                $this->view('auth/login', $data);
                return;
            }
        }
        $this->view('auth/login');
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $userModel = $this->model('User');
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = $_POST['password'];

            if ($userModel->register($name, $email, $password)) {
                header("Location: " . BASE_URL . "auth/login");
                exit;
            } else {
                $data['error'] = "Gagal mendaftar. Email mungkin sudah digunakan.";
                $this->view('auth/register', $data);
                return;
            }
        }

        $this->view('auth/register');
    }

    public function logout()
    {
        session_start();
        session_destroy();
        header("Location: " . BASE_URL . "auth/login");
        exit;
    }
}
