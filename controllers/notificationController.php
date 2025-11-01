<?php
// controllers/NotificationController.php
include_once(__DIR__ . '/../models/notification.php');
include_once(__DIR__ . '/../config/constants.php');

class NotificationController {
    private $notificationModel;

    public function __construct($db) {
        $this->notificationModel = new Notification($db);
    }

    public function createNotification($user_type, $user_id, $title, $notification) {
        if (!$user_type || !$user_id || !$notification) return "all notification parameters are required";
        return $this->notificationModel->createNotification($user_type, $user_id, $title, $notification);
    }

    public function readNotifications($user_id) {
        if (!$user_id) return null;
        return $this->notificationModel->readNotification($user_id); 
    }
}