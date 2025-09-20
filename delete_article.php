<?php
session_start();
require_once "core/Article.php";
require_once "config/dbConfig.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: my_articles.php");
    exit;
}

$article = new Article(
    $dbConfig['host'],
    $dbConfig['dbname'],
    $dbConfig['user'],
    $dbConfig['pass']
);

$id = $_GET['id'];
$data = $article->getById($id);

if ($data['author_id'] != $_SESSION['user_id']) {
    header("Location: my_articles.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $article->delete($id);
    header("Location: my_articles.php?deleted=1");
    exit;
}
?>
<?php include "templates/header.php"; ?>
<div class="min-h-screen flex items-center justify-center bg-gradient-to-r from-pink-200 via-yellow-200 to-blue-200">
    <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-lg text-center">
        <h1 class="text-2xl font-bold text-red-600 mb-4">⚠️ Confirm Deletion</h1>
        <p class="mb-6 text-gray-700">Are you sure you want to delete the article:<br>
            <span class="font-semibold text-black">"<?= htmlspecialchars($data['title']) ?>"</span>?</p>

        <form method="POST" class="flex justify-center gap-4">
            <button type="submit"
                    class="bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-6 rounded-lg shadow-md">
                🗑️ Yes, Delete
            </button>
            <a href="my_articles.php"
               class="bg-gray-400 hover:bg-gray-500 text-white font-semibold py-2 px-6 rounded-lg shadow-md">
                ❌ Cancel
            </a>
        </form>
    </div>
</div>
<?php include "templates/footer.php"; ?>
