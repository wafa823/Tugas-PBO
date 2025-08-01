<?php

class Camera extends Model
{
    private $conn;

    public function __construct()
    {
        parent::__construct();
        $this->conn = $this->getConnection();
    }

    public function getAll()
    {
        $sql = "SELECT * FROM cameras ORDER BY id DESC";
        $result = $this->conn->query($sql);

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        return $data;
    }

    public function getById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM cameras WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // === METHOD CREATE DISESUAIKAN ===
    public function create($data)
    {
        // 1. Tambahkan 'status' ke dalam query SQL
        $sql = "INSERT INTO cameras (name, description, specs, image, price_per_day, status) VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($sql);

        // 2. Tambahkan 's' untuk status dan $data['status'] di bind_param
        $stmt->bind_param(
            "ssssis", 
            $data['name'], 
            $data['description'],
            $data['specs'], 
            $data['gambar'], // Sebelumnya $data['gambar']
            $data['price_per_day'],
            $data['status']
        );

        return $stmt->execute();
    }

    // === METHOD UPDATE DISESUAIKAN ===
    public function update($data)
    {
        // 1. Tambahkan 'status = ?' ke dalam query SQL
        $sql = "UPDATE cameras SET name = ?, description = ?, specs = ?, image = ?, price_per_day = ?, status = ? WHERE id = ?";
        
        $stmt = $this->conn->prepare($sql);
        
        // 2. Tambahkan 's' untuk status dan $data['status'] di bind_param
        $stmt->bind_param(
            "ssssisi",
            $data['name'],
            $data['description'],
            $data['specs'],
            $data['gambar'], // Sebelumnya $data['gambar']
            $data['price_per_day'],
            $data['status'],
            $data['id']
        );

        return $stmt->execute();
    }

    // === METHOD DELETE TETAP SAMA ===
    public function delete($id)
    {
        $sql = "DELETE FROM cameras WHERE id = ?";
        
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}