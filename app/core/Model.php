<?php

class Model
{
    protected $db;

    public function __construct()
    {
        $this->db = new Database(); // Instance dari class Database
    }

    protected function getConnection()
    {
        return $this->db->getConnection(); // Ambil koneksi mysqli
    }
}
