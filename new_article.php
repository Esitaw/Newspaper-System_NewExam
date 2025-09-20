<?php
session_start();
require_once "config/dbConfig.php";
require_once "core/Article.php";
require_once "categories/Category.php"; 

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'writer') {
    header("Location: login.php");
    exit;
}

$article = new Article($dbConfig['host'], $dbConfig['dbname'], $dbConfig['user'], $dbConfig['pass']);
$categoryObj = new Category();
$categories = $categoryObj->getCategories(); // fetch all categories

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $categoryId = $_POST['category_id'] ?? null;

    $imageName = null;
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $imageName = basename($_FILES['image']['name']); // store only filename
        move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $imageName);
    }

    // Create article with category
    $article->createArticle($_SESSION['user_id'], $title, $content, $imageName, $categoryId);

    header("Location: my_articles.php");
    exit;
}
?>
<?php include "templates/header.php"; ?>

<div class="min-h-screen flex items-center justify-center bg-gradient-to-r from-blue-200 via-pink-200 to-yellow-200">
    <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-2xl">
        <h2 class="text-2xl font-bold text-blue-700 mb-4">➕ Create New Article</h2>
        <form method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="text" name="title" placeholder="Article Title" required
                   class="w-full border p-3 rounded-lg">

            <textarea name="content" placeholder="Write your article content..." required
                      class="w-full border p-3 rounded-lg h-40"></textarea>

            <!-- Category Dropdown -->
            <select name="category_id" class="w-full border p-3 rounded-lg" required>
                <option value="">Select Category</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>

            <input type="file" name="image" class="w-full">

            <button type="submit"
                    class="bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-4 rounded-lg shadow-md">
                ✅ Publish
            </button>
        </form>
    </div>
</div>

<?php include "templates/footer.php"; ?>
