<?php
class Chat {
    private $conn;
    private $table_name = 'messages';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function sendMessage($student_id, $staff_id, $message) {
        $stmt = $this->conn->prepare("INSERT into {$this->table_name} (student_id, staff_id, message) VALUES ( ?, ?, ?, NOW() )");
        return $stmt->execute([$student_id, $staff_id, $message]);
    }

    public function updateMessage($message_id, $message) {
        $stmt = $this->conn->prepare("UPDATE {$this->table_name} SET message = ? WHERE message_id = ?");
        return $stmt->execute([$message, $message_id]);
    }

    public function deleteMessage($message_id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table_name} WHERE message_id = ?");
        return $stmt->execute([$message_id]);
    }
}