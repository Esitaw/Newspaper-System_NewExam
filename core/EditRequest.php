<?php
require_once "Database.php";

class EditRequest extends Database {
    public function requestEdit($articleId, $requesterId) {
        $this->query("INSERT INTO edit_requests (article_id, requester_id, status) VALUES (?, ?, 'Pending')",
            [$articleId, $requesterId]);
    }

    public function respondRequest($requestId, $status) {
        $this->query("UPDATE edit_requests SET status = ? WHERE id = ?", [$status, $requestId]);

        if ($status === 'Accepted') {
            $req = $this->query("SELECT * FROM edit_requests WHERE id = ?", [$requestId])->fetch(PDO::FETCH_ASSOC);
            $this->query("INSERT INTO shared_articles (article_id, user_id) VALUES (?, ?)", 
                         [$req['article_id'], $req['requester_id']]);
        }
    }
}
