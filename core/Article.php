<?php
require_once "Database.php";

class Article extends Database {

    public function createArticle($authorId, $title, $content, $imagePath = null, $categoryId = null) {
        $this->query(
            "INSERT INTO articles (author_id, title, content, image, category_id) VALUES (?, ?, ?, ?, ?)",
            [$authorId, $title, $content, $imagePath, $categoryId]
        );
    }

    public function getById($articleId) {
        return $this->query(
            "SELECT * FROM articles WHERE id = ?",
            [$articleId]
        )->fetch(PDO::FETCH_ASSOC);
    }

    public function getAllByAuthor($authorId) {
        return $this->query(
            "SELECT * FROM articles WHERE author_id = ? ORDER BY created_at DESC",
            [$authorId]
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSharedArticles($userId) {
        return $this->query(
            "SELECT a.* FROM shared_articles s 
             JOIN articles a ON s.article_id = a.id 
             WHERE s.user_id = ?",
            [$userId]
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getArticlesByUser($userId) {
        return $this->getAllByAuthor($userId);
    }

    public function edit($articleId, $title, $content, $imagePath = null, $categoryId = null) {
        if ($imagePath) {
            $this->query(
                "UPDATE articles SET title = ?, content = ?, image = ?, category_id = ?, updated_at = NOW() WHERE id = ?",
                [$title, $content, $imagePath, $categoryId, $articleId]
            );
        } else {
            $this->query(
                "UPDATE articles SET title = ?, content = ?, category_id = ?, updated_at = NOW() WHERE id = ?",
                [$title, $content, $categoryId, $articleId]
            );
        }
    }

    public function delete($articleId) {
        $this->query("DELETE FROM articles WHERE id = ?", [$articleId]);
    }

    public function deleteByAdmin($articleId, $adminId) {
        $article = $this->getById($articleId);
        if (!$article) return false;

        $this->query("DELETE FROM articles WHERE id = ?", [$articleId]);

        $note = "Your article '{$article['title']}' was deleted by an admin.";
        $this->addNotification($article['author_id'], $note, $adminId);

        return true;
    }

    public function getAll() {
        return $this->query(
            "SELECT a.*, u.username, c.name AS category_name 
             FROM articles a 
             JOIN users u ON a.author_id = u.id
             LEFT JOIN categories c ON a.category_id = c.id
             ORDER BY a.created_at DESC"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getArticlesByCategory($categoryId) {
        return $this->query(
            "SELECT a.*, u.username 
             FROM articles a 
             JOIN users u ON a.author_id = u.id
             WHERE a.category_id = ? 
             ORDER BY a.created_at DESC",
            [$categoryId]
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function requestEdit($articleId, $writerId, $reason) {
        $this->query(
            "INSERT INTO edit_requests (article_id, requester_id, reason, status) 
             VALUES (?, ?, ?, 'Pending')",
            [$articleId, $writerId, $reason]
        );
    }

    public function respondToEditRequest($requestId, $authorId, $status) {
        $this->query(
            "UPDATE edit_requests 
             SET status = ?, reviewed_by = ?, reviewed_at = NOW() 
             WHERE id = ?",
            [$status, $authorId, $requestId]
        );
    }

    public function getEditRequests($articleId) {
        return $this->query(
            "SELECT er.*, u.username AS requester_name 
             FROM edit_requests er
             JOIN users u ON er.requester_id = u.id
             WHERE er.article_id = ?",
            [$articleId]
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    private function addNotification($userId, $message, $senderId = null) {
        $this->query(
            "INSERT INTO notifications (user_id, message, sender_id) VALUES (?, ?, ?)",
            [$userId, $message, $senderId]
        );
    }

    public function getNotifications($userId) {
        return $this->query(
            "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC",
            [$userId]
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllWithCategory() {
        return $this->query("
            SELECT a.*, u.username, c.name AS category_name
            FROM articles a
            JOIN users u ON a.author_id = u.id
            LEFT JOIN categories c ON a.category_id = c.id
            ORDER BY a.created_at DESC
        ")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getArticlesByUserWithCategory($userId) {
        return $this->query("
            SELECT a.*, c.name AS category_name
            FROM articles a
            LEFT JOIN categories c ON a.category_id = c.id
            WHERE a.author_id = ?
            ORDER BY a.created_at DESC
        ", [$userId])->fetchAll(PDO::FETCH_ASSOC);
    }
}
