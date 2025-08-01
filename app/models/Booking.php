<?php

class Booking extends Model
{
    private $conn;

    public function __construct()
    {
        parent::__construct();
        $this->conn = $this->getConnection();
    }

    // Menyimpan booking baru
    public function create($data)
    {
        $stmt = $this->conn->prepare("
            INSERT INTO bookings (user_id, camera_id, start_date, end_date, status)
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "iisss",
            $data['user_id'],
            $data['camera_id'],
            $data['start_date'],
            $data['end_date'],
            $data['status']
        );

        return $stmt->execute();
    }

    // Mengambil semua booking milik user
    public function getByUser($user_id)
    {
        $stmt = $this->conn->prepare("
            SELECT b.*, c.name AS nama_kamera
            FROM bookings b
            JOIN cameras c ON b.camera_id = c.id
            WHERE b.user_id = ?
            ORDER BY b.created_at DESC
        ");

        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // (Opsional) Digunakan oleh admin
    public function getAll()
    {
        $sql = "
            SELECT b.*, u.name AS nama_user, c.name AS nama_kamera
            FROM bookings b
            JOIN users u ON b.user_id = u.id
            JOIN cameras c ON b.camera_id = c.id
            ORDER BY b.created_at DESC
        ";

        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Update status booking
    public function updateStatus($booking_id, $status)
    {
        $stmt = $this->conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $booking_id);
        return $stmt->execute();
    }
}
