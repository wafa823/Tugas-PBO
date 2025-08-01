<?php

 abstract class Controller
{
    // Panggil view
    public function view($view, $data = [])
    {
        $viewPath = "../app/views/" . $view . ".php";
        if (file_exists($viewPath)) {
            // Ekstrak array agar bisa digunakan sebagai variabel di view
            extract($data);
            require_once $viewPath;
        } else {
            echo "<p style='color:red;'>View <strong>$view</strong> tidak ditemukan.</p>";
        }
    }

    // Panggil model
    public function model($model)
    {
        $modelClass = ucfirst($model);
        if (file_exists("../app/models/" . $modelClass . ".php")) {
            require_once "../app/models/" . $modelClass . ".php";
            return new $modelClass;
        } else {
            echo "<p style='color:red;'>Model <strong>$model</strong> tidak ditemukan.</p>";
            return null;
        }
    }
}
