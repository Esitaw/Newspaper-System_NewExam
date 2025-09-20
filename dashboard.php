<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
require_once "categories/Category.php";
$categoryObj = new Category();
$categories = $categoryObj->getCategories(); // fetch all categories
?>
<?php include "templates/header.php"; ?>

<div class="min-h-screen flex items-center justify-center bg-gradient-to-r from-pink-200 via-yellow-200 to-blue-200">
    <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-3xl text-center">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-blue-700">
                Welcome, <?= ucfirst($_SESSION['role']); ?>! 🎉
            </h1>
            <p class="text-gray-600 mt-2">You are logged in to the School Newspaper System 📰</p>
        </div>

        <?php if ($_SESSION['role'] === 'admin'): ?>
            <div class="space-y-4">
                <a href="manage_articles.php"
                   class="block bg-blue-500 hover:bg-blue-600 text-white font-semibold py-3 px-6 rounded-lg shadow-md transition duration-200">
                    🛡️ Manage Articles
                </a>

                <a href="categories/manage_categories.php"
                   class="block bg-purple-500 hover:bg-purple-600 text-white font-semibold py-3 px-6 rounded-lg shadow-md transition duration-200">
                    🗂 Manage Categories
                </a>

                <form method="GET" class="mt-4 flex justify-center space-x-2">
                    <select name="category_filter" class="border rounded-lg p-2">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= (isset($_GET['category_filter']) && $_GET['category_filter'] == $cat['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit"
                            class="bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-4 rounded-lg">
                        Filter
                    </button>
                </form>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-4">
                <a href="my_articles.php"
                   class="bg-green-500 hover:bg-green-600 text-white font-semibold py-6 px-6 rounded-lg shadow-md transition duration-200">
                    ✍️ My Articles
                </a>
                <a href="all_articles.php"
                   class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-6 px-6 rounded-lg shadow-md transition duration-200">
                    🌍 Browse All Articles
                </a>
                <a href="shared_articles.php"
                   class="bg-purple-500 hover:bg-purple-600 text-white font-semibold py-6 px-6 rounded-lg shadow-md transition duration-200">
                    🤝 Shared Articles
                </a>
                <a href="edit_requests.php"
                   class="bg-red-500 hover:bg-red-600 text-white font-semibold py-6 px-6 rounded-lg shadow-md transition duration-200">
                    📩 Edit Requests
                </a>
            </div>
        <?php endif; ?>

        <div class="mt-6">
            <a href="logout.php"
               class="text-red-500 font-semibold hover:underline">
                Logout
            </a>
        </div>
    </div>
</div>

<?php include "templates/footer.php"; ?>
