<?php
session_start();
require_once "core/Article.php";
require_once "categories/Category.php";
require_once "config/dbConfig.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Initialize Article and Category
$article = new Article(
    $dbConfig['host'],
    $dbConfig['dbname'],
    $dbConfig['user'],
    $dbConfig['pass']
);

$categoryObj = new Category();
$categories = $categoryObj->getCategories(); // fetch all categories

$message = "";

// Check for article ID
if (!isset($_GET['id'])) {
    header("Location: my_articles.php");
    exit;
}

$id = $_GET['id'];
$data = $article->getById($id);

// Ensure current user is the author
if ($data['author_id'] != $_SESSION['user_id']) {
    header("Location: my_articles.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $categoryId = $_POST['category_id'] ?? null;
    $imageName = $data['image']; // current image filename

    // Handle image upload
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $imageName = basename($_FILES['image']['name']); // store only filename
        move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $imageName);
    }

    // Update article with category and image
    $article->query(
        "UPDATE articles SET title=?, content=?, image=?, category_id=? WHERE id=?",
        [$title, $content, $imageName, $categoryId, $id]
    );

    $message = "✅ Article updated successfully!";
    $data = $article->getById($id); // refresh data
}
?>
<?php include "templates/header.php"; ?>

<div class="min-h-screen flex items-center justify-center bg-gradient-to-r from-pink-200 via-yellow-200 to-blue-200">
    <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-2xl">
        <h1 class="text-3xl font-bold text-blue-700 mb-6">📝 Edit Article</h1>

        <?php if ($message): ?>
            <p class="text-green-600 font-semibold mb-4"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="text" name="title" value="<?= htmlspecialchars($data['title']) ?>" required
                   class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-300">

            <textarea name="content" rows="6" required
                      class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-300"><?= htmlspecialchars($data['content']) ?></textarea>

            <!-- Category Dropdown -->
            <select name="category_id" class="w-full border p-3 rounded-lg" required>
                <option value="">Select Category</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= ($data['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <input type="file" name="image" class="w-full border rounded-lg px-4 py-2">

            <?php if (!empty($data['image'])): ?>
                <img src="uploads/<?= htmlspecialchars($data['image']) ?>" alt="Current Image"
                     class="w-32 mt-2 rounded">
            <?php endif; ?>

            <button type="submit"
                    class="w-full bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 rounded-lg shadow-md">
                💾 Save Changes
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="my_articles.php" class="text-blue-500 font-semibold hover:underline">⬅ Back to My Articles</a>
        </div>
    </div>
</div>

<?php include "templates/footer.php"; ?>
