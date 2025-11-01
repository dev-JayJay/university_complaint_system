<?php
include_once(__DIR__ . '/../config/db.php');
include_once(__DIR__ . '/../models/complaint.php');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $complaint_id = $_GET['complaint_id'];
    $model =  new Complaint($conn);
    $complaint = $model->getComplaintByID($complaint_id);
    echo json_encode($complaint ?: ['error' => 'Complaint not found']);
    exit;
}

echo json_encode(['error' => 'Invalid request']);
exit;