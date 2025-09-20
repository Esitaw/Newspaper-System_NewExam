<?php
session_start();
require_once "core/Article.php";
require_once "config/dbConfig.php";
require_once "categories/Category.php"; // include category class

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$article = new Article($host, $dbname, $user, $pass);
$categoryObj = new Category();
$categories = $categoryObj->getCategories(); // fetch all categories

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $category_id = $_POST['category_id'] ?? null; // get selected category
    $imagePath = "";

    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        $imagePath = $targetDir . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);
    }

    // save article with category
    $article->createArticle($_SESSION['user_id'], $title, $content, $imagePath, $category_id);
    $message = "✅ Article created successfully!";
}
?>

<?php include "templates/header.php"; ?>
<div class="min-h-screen flex items-center justify-center bg-gradient-to-r from-pink-200 via-yellow-200 to-blue-200">
    <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-2xl">
        <h1 class="text-3xl font-bold text-blue-700 mb-6">✍️ Add New Article</h1>

        <?php if ($message): ?>
            <p class="text-green-600 font-semibold mb-4"><?= $message ?></p>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="text" name="title" placeholder="Article Title" required
                   class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-300">

            <textarea name="content" rows="6" placeholder="Write your article..." required
                      class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-300"></textarea>

            <!-- Category Dropdown -->
            <select name="category_id" class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-300" required>
                <option value="">Select Category</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>

            <input type="file" name="image" class="w-full border rounded-lg px-4 py-2">

            <button type="submit"
                    class="w-full bg-green-500 hover:bg-green-600 text-white font-semibold py-2 rounded-lg shadow-md">
                ✅ Submit
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="my_articles.php" class="text-blue-500 font-semibold hover:underline">⬅ Back to My Articles</a>
        </div>
    </div>
</div>
<?php include "templates/footer.php"; ?>
