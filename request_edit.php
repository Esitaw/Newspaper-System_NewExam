<?php
session_start();
require_once "config/dbConfig.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'writer') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['article_id'])) {
    $articleId = intval($_POST['article_id']);
    $userId = $_SESSION['user_id'];

    try {
        $pdo = new PDO(
            "mysql:host=" . $dbConfig['host'] . ";dbname=" . $dbConfig['dbname'],
            $dbConfig['user'],
            $dbConfig['pass'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        $check = $pdo->prepare("SELECT * FROM edit_requests WHERE article_id = ? AND requester_id = ? AND status = 'pending'");
        $check->execute([$articleId, $userId]);

        if ($check->rowCount() > 0) {
            $_SESSION['message'] = "⚠️ You already requested permission to edit this article.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO edit_requests (article_id, requester_id) VALUES (?, ?)");
            $stmt->execute([$articleId, $userId]);

            $_SESSION['message'] = "✅ Request sent successfully! Please wait for approval.";
        }
    } catch (PDOException $e) {
        $_SESSION['message'] = "❌ Error: " . $e->getMessage();
    }
}

header("Location: view_article.php?id=" . $articleId);
exit;
