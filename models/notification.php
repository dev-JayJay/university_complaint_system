<?php

class Notification {
    private $conn;
    private $table_name = 'notifications';

    public function __construct($db) {
        $this->conn = $db;
    }

    // user type enum 1 admin, 2 staff, 3 student
    public function createNotification($user_type, $user_id, $title, $notification) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table_name} (user_type, user_id, title, notification) VALUES ( ?, ?, ?, ? )");
        return $stmt->execute([$user_type, $user_id, $title, $notification]);
    }

    public function readNotification($user_id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table_name} WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $notifications ?: [];
    }
}