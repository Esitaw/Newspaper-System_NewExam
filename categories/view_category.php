<?php
require_once __DIR__ . '/../core/Article.php';
require_once __DIR__ . '/Category.php';
require_once __DIR__ . '/../config/dbConfig.php'; // include DB config

$categoryObj = new Category();
$articleObj = new Article(
    $dbConfig['host'],
    $dbConfig['dbname'],
    $dbConfig['user'],
    $dbConfig['pass']
);

$cat_id = $_GET['cat_id'] ?? null;
if ($cat_id) {
    $category = $categoryObj->getCategoryById($cat_id);
    $articles = $articleObj->getArticlesByCategory($cat_id);
} else {
    header("Location: ../index.php");
    exit;
}
?>

<h2>Articles in <?= htmlspecialchars($category['name']) ?></h2>
<?php foreach ($articles as $art): ?>
    <h3><?= htmlspecialchars($art['title']) ?></h3>
    <p><?= htmlspecialchars($art['content']) ?></p>
<?php endforeach; ?>
