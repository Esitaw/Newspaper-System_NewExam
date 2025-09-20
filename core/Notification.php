<?php
require_once "Database.php";

class Notification extends Database {

    public function create($userId, $message) {
        return $this->send($userId, $message);
    }

    public function send($userId, $message) {
        $this->query(
            "INSERT INTO notifications (user_id, message) VALUES (?, ?)",
            [$userId, $message]
        );
    }

    public function getUserNotifications($userId) {
        return $this->query(
            "SELECT * 
             FROM notifications
             WHERE user_id = ?
             ORDER BY created_at DESC",
            [$userId]
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByUser($userId) {
        return $this->getUserNotifications($userId);
    }

    public function markAsRead($notificationId) {
        $this->query(
            "UPDATE notifications SET is_read = 1 WHERE id = ?",
            [$notificationId]
        );
    }

    public function delete($notificationId) {
        $this->query(
            "DELETE FROM notifications WHERE id = ?",
            [$notificationId]
        );
    }

    public function unreadCount($userId) {
        return (int) $this->query(
            "SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0",
            [$userId]
        )->fetchColumn();
    }
}
