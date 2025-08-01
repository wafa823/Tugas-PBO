<?php
 class Database
{
    private $host;
    private $user;
    private $pass;
    private $dbname;

    protected $conn;

    public function __construct()
    {
        $config = require __DIR__ . '/../../config/database.php';

        $this->host   = $config['host'];
        $this->user   = $config['user'];
        $this->pass   = $config['password'];
        $this->dbname = $config['database'];

        $this->connect();
    }

    private function connect()
    {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);

        if ($this->conn->connect_error) {
            die('Koneksi gagal: ' . $this->conn->connect_error);
        }

    }

    public function getConnection()
    {
        return $this->conn;
    }
}
