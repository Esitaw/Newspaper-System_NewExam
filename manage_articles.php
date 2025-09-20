<?php
session_start();
require_once "core/Article.php";
require_once "core/Notification.php";
require_once "core/EditRequest.php";
require_once "categories/Category.php";
require_once "config/dbConfig.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$article = new Article($dbConfig['host'], $dbConfig['dbname'], $dbConfig['user'], $dbConfig['pass']);
$notification = new Notification($dbConfig['host'], $dbConfig['dbname'], $dbConfig['user'], $dbConfig['pass']);
$editRequest = new EditRequest($dbConfig['host'], $dbConfig['dbname'], $dbConfig['user'], $dbConfig['pass']);

$categoryObj = new Category();
$categories = $categoryObj->getCategories();

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $data = $article->getById($id);

    if ($data) {
        $article->delete($id);
        $notification->send(
            $data['author_id'],
            "❌ Your article titled '{$data['title']}' was deleted by the admin."
        );
        header("Location: manage_articles.php?deleted=1");
        exit;
    }
}

// Optional category filter
$categoryFilter = $_GET['category_filter'] ?? null;

try {
    $pdo = new PDO(
        "mysql:host=" . $dbConfig['host'] . ";dbname=" . $dbConfig['dbname'],
        $dbConfig['user'],
        $dbConfig['pass'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $sql = "
        SELECT a.id, a.title, a.author_id, u.username, c.name AS category_name, a.created_at
        FROM articles a
        JOIN users u ON a.author_id = u.id
        LEFT JOIN categories c ON a.category_id = c.id
    ";

    if ($categoryFilter) {
        $sql .= " WHERE a.category_id = :cat_id ";
        $stmt = $pdo->prepare($sql . " ORDER BY a.created_at DESC");
        $stmt->execute(['cat_id' => $categoryFilter]);
    } else {
        $stmt = $pdo->query($sql . " ORDER BY a.created_at DESC");
    }

    $allArticles = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
<?php include "templates/header.php"; ?>

<div class="min-h-screen bg-gradient-to-r from-pink-200 via-yellow-200 to-blue-200 p-6">
    <div class="bg-white shadow-xl rounded-2xl p-6 max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold text-blue-700 mb-6 text-center">📰 Manage All Articles</h1>

        <?php if (isset($_GET['deleted'])): ?>
            <p class="text-green-600 font-semibold mb-4 text-center">
                ✅ Article deleted and author notified!
            </p>
        <?php endif; ?>

        <!-- Category Filter -->
        <form method="GET" class="mb-4 flex justify-center space-x-2">
            <select name="category_filter" class="border rounded-lg p-2">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= ($categoryFilter == $cat['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit"
                    class="bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-4 rounded-lg">
                Filter
            </button>
        </form>

        <table class="w-full border border-gray-300 rounded-lg overflow-hidden text-center">
            <thead class="bg-blue-500 text-white">
                <tr>
                    <th class="px-4 py-2 text-center">ID</th>
                    <th class="px-4 py-2 text-left">Title</th>
                    <th class="px-4 py-2 text-center">Author</th>
                    <th class="px-4 py-2 text-center">Category</th>
                    <th class="px-4 py-2 text-center">Created At</th>
                    <th class="px-4 py-2 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($allArticles as $a): ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-2 text-center"><?= $a['id'] ?></td>
                        <td class="px-4 py-2 font-semibold text-left"><?= htmlspecialchars($a['title']) ?></td>
                        <td class="px-4 py-2 text-center"><?= htmlspecialchars($a['username']) ?></td>

                        <!-- Category badge -->
                        <td class="px-4 py-2 text-center">
                            <span class="inline-block px-2 py-1 text-xs font-semibold rounded-full
                                <?= $a['category_name'] ? 'bg-blue-200 text-blue-800' : 'bg-gray-200 text-gray-700' ?>">
                                <?= htmlspecialchars($a['category_name'] ?? 'Uncategorized') ?>
                            </span>
                        </td>

                        <td class="px-4 py-2 text-center"><?= date("F j, Y", strtotime($a['created_at'])) ?></td>
                        <td class="px-4 py-2 text-center space-x-2">
                            <a href="view_article.php?id=<?= $a['id'] ?>"
                               class="bg-green-500 hover:bg-green-600 text-white py-1 px-3 rounded-lg shadow">
                               👁 View
                            </a>
                            <a href="manage_articles.php?delete=<?= $a['id'] ?>"
                               class="bg-red-500 hover:bg-red-600 text-white py-1 px-3 rounded-lg shadow"
                               onclick="return confirm('Are you sure you want to delete this article?');">
                               🗑 Delete
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($allArticles)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-gray-500">No articles available.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "templates/footer.php"; ?>
