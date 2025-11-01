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
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getComplaintByID($complaint_id) {
        $stmt = $this->conn->prepare("SELECT c.*, s.first_name AS student_first_name, s.last_name As student_last_name FROM {$this->table_name} AS c JOIN students AS s ON c.student_id = s.student_id WHERE complaint_id = ? ORDER BY created_at DESC");
        $stmt->execute([$complaint_id]);
        $complaints = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $complaints ?: [];
    }

    public function getAllComplaintsByStudent($student_id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table_name} WHERE student_id = ? ORDER BY created_at DESC");
        $stmt->execute([$student_id]);
        $complaints = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $complaints ?: [];
    }

    public function getAllStaffComplaints($staff_id) {
        $stmt = $this->conn->prepare("SELECT c.*, s.first_name AS student_first_name, s.last_name AS student_last_name FROM {$this->table_name} AS c JOIN students AS s ON c.student_id = s.student_id  WHERE staff_id = ? ORDER BY created_at DESC");
        $stmt->execute([$staff_id]);
        $complaints = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $complaints ?: [];
    }

    public function updateComplaint($complaint_id, $subject, $description) {
        $stmt = $this->conn->prepare("UPDATE {$this->table_name} SET subject = ?, description = ? updated_at = NOW() WHERE complaint_id = ?");
        return $stmt->execute([$subject, $description, $complaint_id]);
    }

    public function updateComplaintStatus($complaint_id, $status) {
        $stmt = $this->conn->prepare("UPDATE {$this->table_name} SET status = ?, updated_at = NOW() WHERE complaint_id = ?");
        return $stmt->execute([$status, $complaint_id]);
    }


    public function deleteComplaint($complaint_id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table_name} WHERE complaint_id = ?");
        return $stmt->execute([$complaint_id]);
    }
}