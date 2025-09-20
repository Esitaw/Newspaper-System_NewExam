<?php
session_start();
require_once "config/dbConfig.php";
require_once "core/Article.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$article = new Article($dbConfig['host'], $dbConfig['dbname'], $dbConfig['user'], $dbConfig['pass']);
$shared = $article->getSharedArticles($_SESSION['user_id']);
?>
<?php include "templates/header.php"; ?>
<div class="min-h-screen bg-gradient-to-r from-green-200 via-yellow-200 to-blue-200 py-10 px-4">
    <div class="max-w-5xl mx-auto bg-white shadow-xl rounded-2xl p-8">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-purple-700">🤝 Shared Articles</h2>
            <p class="text-gray-600">Here are the articles that you have access to edit or view 📚</p>
        </div>

        <?php if (empty($shared)): ?>
            <p class="text-center text-gray-500 text-lg">No shared articles yet 🚀</p>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <?php foreach ($shared as $a): ?>
                    <div class="bg-gradient-to-r from-purple-100 via-pink-100 to-yellow-100 p-6 rounded-xl shadow-md hover:shadow-lg transition">
                        <h3 class="text-xl font-semibold text-blue-700 mb-2">
                            <?= htmlspecialchars($a['title']) ?>
                        </h3>
                        <p class="text-gray-700 mb-3">
                            <?= htmlspecialchars(substr($a['content'], 0, 120)) ?>...
                        </p>
                        <a href="view_article.php?id=<?= $a['id'] ?>"
                           class="inline-block bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition">
                            📖 Read More
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php include "templates/footer.php"; ?>
