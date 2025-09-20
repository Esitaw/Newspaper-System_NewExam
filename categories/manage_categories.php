<?php
require_once __DIR__ . '/../core/User.php';
require_once __DIR__ . '/../categories/Category.php';
require_once __DIR__ . '/../config/dbConfig.php';
session_start();

// Initialize User with DB credentials
$user = new User(
    $dbConfig['host'],
    $dbConfig['dbname'],
    $dbConfig['user'],
    $dbConfig['pass']
);

// Only allow admin
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// Initialize Category with DB credentials
$category = new Category(
    $dbConfig['host'],
    $dbConfig['dbname'],
    $dbConfig['user'],
    $dbConfig['pass']
);

// Handle adding new category
if (isset($_POST['add_category']) && !empty($_POST['category_name'])) {
    $category->addCategory($_POST['category_name']);
    header("Location: manage_categories.php");
    exit;
}

// Handle delete category
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $category->deleteCategory($id);
    header("Location: manage_categories.php");
    exit;
}

// Fetch categories
$categories = $category->getCategories();
?>

<?php include __DIR__ . '/../templates/header.php'; ?>

<div class="min-h-screen bg-gradient-to-r from-purple-200 via-pink-200 to-yellow-200 p-6">
    <div class="bg-white shadow-xl rounded-2xl p-6 max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-purple-700 mb-6 text-center">📂 Manage Categories</h1>

        <!-- Add Category Form -->
        <form method="POST" class="mb-6 flex space-x-2">
            <input type="text" name="category_name" placeholder="New Category"
                   class="flex-1 border p-3 rounded-lg" required>
            <button type="submit" name="add_category"
                    class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg shadow-md">
                ➕ Add
            </button>
        </form>

        <!-- Categories Table -->
        <table class="w-full border border-gray-300 rounded-lg overflow-hidden text-center">
            <thead class="bg-purple-500 text-white">
                <tr>
                    <th class="px-4 py-2">ID</th>
                    <th class="px-4 py-2 text-left">Category Name</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $cat): ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-2"><?= $cat['id'] ?></td>
                            <td class="px-4 py-2 text-left font-semibold"><?= htmlspecialchars($cat['name']) ?></td>
                            <td class="px-4 py-2 space-x-2">
                                <a href="edit_category.php?id=<?= $cat['id'] ?>"
                                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-lg shadow">
                                   ✏️ Edit
                                </a>
                                <a href="manage_categories.php?delete=<?= $cat['id'] ?>"
                                   class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg shadow"
                                   onclick="return confirm('Are you sure you want to delete this category?');">
                                   🗑️ Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="py-4 text-gray-500">No categories available.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>
