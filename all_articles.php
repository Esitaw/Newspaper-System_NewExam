<?php
session_start();
require_once "core/Article.php";
require_once "categories/Category.php";
require_once "config/dbConfig.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'writer') {
    header("Location: login.php");
    exit;
}

$article = new Article($dbConfig['host'], $dbConfig['dbname'], $dbConfig['user'], $dbConfig['pass']);
$allArticles = $article->getAllWithCategory(); // fetch with category
?>
<?php include "templates/header.php"; ?>

<div class="min-h-screen bg-gradient-to-r from-pink-200 via-yellow-200 to-blue-200 p-6">
    <div class="bg-white shadow-xl rounded-2xl p-6 max-w-5xl mx-auto">
        <h1 class="text-3xl font-bold text-blue-700 mb-6 text-center">📰 All Articles</h1>

        <table class="w-full border border-gray-300 rounded-lg overflow-hidden text-center">
            <thead class="bg-blue-500 text-white">
                <tr>
                    <th class="px-4 py-2">ID</th>
                    <th class="px-4 py-2 text-left">Title</th>
                    <th class="px-4 py-2">Category</th>
                    <th class="px-4 py-2">Author</th>
                    <th class="px-4 py-2">Created At</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($allArticles as $a): ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-2"><?= $a['id'] ?></td>
                        <td class="px-4 py-2 text-left font-semibold"><?= htmlspecialchars($a['title']) ?></td>
                        <td class="px-4 py-2">
                            <span class="inline-block px-2 py-1 text-xs font-semibold rounded-full
                                <?= $a['category_name'] ? 'bg-blue-200 text-blue-800' : 'bg-gray-200 text-gray-700' ?>">
                                <?= htmlspecialchars($a['category_name'] ?? 'Uncategorized') ?>
                            </span>
                        </td>
                        <td class="px-4 py-2"><?= htmlspecialchars($a['username']) ?></td>
                        <td class="px-4 py-2"><?= date("F j, Y", strtotime($a['created_at'])) ?></td>
                        <td class="px-4 py-2 space-x-2">
                            <a href="view_article.php?id=<?= $a['id'] ?>"
                               class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-lg shadow">
                               👁 View
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "templates/footer.php"; ?>
