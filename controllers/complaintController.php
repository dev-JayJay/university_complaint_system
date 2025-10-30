<?php

// controllers/complaintController.php
include_once(__DIR__ . '/../models/complaint.php');
include_once(__DIR__ . '/../config/constants.php');

class ComplaintController {
    private $complaintModel;

    public function __construct($db) {
        $this->complaintModel = new Complaint($db);
    }

    public function createComplaint($student_id, $staff_id, $department_id, $faculty_id, $subject, $description, $status) {
        $complaint = $this->complaintModel->createComplaint($student_id, $staff_id, $department_id, $faculty_id, $subject, $description, $status);
        if ($complaint) {
           header('Location: '. BASE_URL . 'views/student/complaints.php');
           exit;
        }   
        return false;
    }

     public function getAllComplaintsByStudent($student_id) {
        return $this->complaintModel->getAllComplaintsByStudent($student_id);
    }

    public function getAllComplaint() {
        return $complaint = $this->complaintModel->getAllComplaint();
    }

}