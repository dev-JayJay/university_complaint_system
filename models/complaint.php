<?php 

class Complaint {
    private $conn;
    private $table_name = 'complaints';

       public function __construct($db) {
        $this->conn = $db;
    }

    public function createComplaint( $student_id, $staff_id, $department_id, $faculty_id, $subject, $description, $status ) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table_name} ( student_id, staff_id, department_id, faculty_id, subject, description, status ) VALUES ( ?, ?, ?, ?, ?, ?, ? )");
        return $stmt->execute([$student_id, $staff_id, $department_id, $faculty_id, $subject, $description, $status]);
    }


    public function getAllComplaint() {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table_name}");
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getComplaintByID($complaint_id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table_name} WHERE complaint_id = ? ORDER BY created_at DESC");
        $stmt->execute([$complaint_id]);
        $complaint = $stmt->fetch(PDO::FETCH_ASSOC);
        return $complaint ?: false;
    }

    public function getAllComplaintsByStudent($student_id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table_name} WHERE student_id = ? ORDER BY created_at DESC");
        $stmt->execute([$student_id]);
        $complaint = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $complaint ?: false;
    }

    public function updateComplaint($complaint_id, $subject, $description, $status) {
        $stmt = $this->conn->prepare("UPDATE {$this->table_name} SET subject = ? description = ? status = ? updated_at = NOW() WHERE complaint_id = ?");
        return $stmt->execute([$subject, $description, $status, $complaint_id]);
    }

    public function deleteComplaint($complaint_id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table_name} WHERE id = ?");
        return $stmt->execute([$complaint_id]);
    }
}