<?php
session_start();
require_once "config/dbConfig.php";
require_once "core/Article.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'writer') {
    header("Location: login.php");
    exit;
}

$article = new Article($dbConfig['host'], $dbConfig['dbname'], $dbConfig['user'], $dbConfig['pass']);
$myArticles = $article->getArticlesByUserWithCategory($_SESSION['user_id']); // fetch with category
?>
<?php include "templates/header.php"; ?>

<div class="min-h-screen flex items-center justify-center bg-gradient-to-r from-green-200 via-yellow-100 to-pink-200">
    <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-4xl">
        <div class="mb-6 text-center">
            <h2 class="text-3xl font-bold text-green-700">✍️ My Articles</h2>
            <p class="text-gray-600 mt-2">Here are the articles you’ve created for the school newspaper.</p>
        </div>

        <div class="mb-6 text-center">
            <a href="new_article.php"
               class="bg-green-500 hover:bg-green-600 text-white font-semibold py-3 px-6 rounded-lg shadow-md transition duration-200">
                ➕ Create New Article
            </a>
        </div>

        <?php if (!empty($myArticles)): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <?php foreach ($myArticles as $a): ?>
                    <div class="border border-gray-200 rounded-xl p-4 shadow hover:shadow-lg transition duration-200 bg-gray-50">
                        <h3 class="text-xl font-semibold text-gray-800 mb-2"><?= htmlspecialchars($a['title']) ?></h3>

                        <!-- Category Badge -->
                        <p class="mb-2">
                            <span class="inline-block px-2 py-1 text-xs font-semibold rounded-full 
                                <?= $a['category_name'] ? 'bg-blue-200 text-blue-800' : 'bg-gray-200 text-gray-700' ?>">
                                <?= htmlspecialchars($a['category_name'] ?? 'Uncategorized') ?>
                            </span>
                        </p>

                        <p class="text-gray-600 mb-4"><?= substr(strip_tags($a['content']), 0, 120) ?>...</p>

                        <?php if (!empty($a['image'])): ?>
                            <img src="uploads/<?= htmlspecialchars($a['image']) ?>" 
                                 alt="Article Image" 
                                 class="rounded-lg w-full h-40 object-cover mb-4">
                        <?php endif; ?>

                        <div class="flex justify-between items-center">
                            <a href="view_article.php?id=<?= $a['id'] ?>" class="text-blue-500 hover:underline">🔍 View</a>
                            <a href="edit_article.php?id=<?= $a['id'] ?>" class="text-yellow-500 hover:underline">✏️ Edit</a>
                            <a href="delete_article.php?id=<?= $a['id'] ?>"
                               onclick="return confirm('Are you sure you want to delete this article?');"
                               class="text-red-500 hover:underline">🗑️ Delete</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-center text-gray-600">No articles yet. Start by creating your first one! 🎉</p>
        <?php endif; ?>
    </div>
</div>

<?php include "templates/footer.php"; ?>
