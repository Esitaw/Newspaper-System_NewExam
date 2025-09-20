<?php
session_start();
require_once "core/Article.php";
require_once "config/dbConfig.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: my_articles.php");
    exit;
}

$article = new Article(
    $dbConfig['host'],
    $dbConfig['dbname'],
    $dbConfig['user'],
    $dbConfig['pass']
);

$data = $article->getById($_GET['id']);

if (!$data) {
    header("Location: my_articles.php");
    exit;
}

try {
    $pdo = new PDO(
        "mysql:host=" . $dbConfig['host'] . ";dbname=" . $dbConfig['dbname'],
        $dbConfig['user'],
        $dbConfig['pass'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $stmt = $pdo->prepare("SELECT username FROM users WHERE id = ?");
    $stmt->execute([$data['author_id']]);
    $author = $stmt->fetch(PDO::FETCH_ASSOC);
    $authorName = $author ? $author['username'] : "Unknown Author";
    $canEdit = false;
    if ($_SESSION['user_id'] == $data['author_id'] || $_SESSION['role'] === 'admin') {
        $canEdit = true;
    } elseif ($_SESSION['role'] === 'writer') {
        $stmt2 = $pdo->prepare("SELECT 1 FROM shared_articles WHERE article_id = ? AND user_id = ?");
        $stmt2->execute([$data['id'], $_SESSION['user_id']]);
        if ($stmt2->fetch()) {
            $canEdit = true;
        }
    }

} catch (PDOException $e) {
    $authorName = "Unknown Author";
    $canEdit = false;
}
?>
<?php include "templates/header.php"; ?>
<div class="min-h-screen flex items-center justify-center bg-gradient-to-r from-pink-200 via-yellow-200 to-blue-200">
    <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-3xl">

        <?php if (isset($_SESSION['message'])): ?>
            <div class="mb-4 p-3 bg-yellow-100 text-yellow-700 rounded-lg shadow">
                <?= $_SESSION['message']; unset($_SESSION['message']); ?>
            </div>
        <?php endif; ?>

        <h1 class="text-3xl font-bold text-blue-700 mb-4">
            <?= htmlspecialchars($data['title']) ?>
        </h1>

        <p class="text-gray-500 text-sm mb-6">
            ✍️ Written by <?= htmlspecialchars($authorName) ?> • <?= date("F j, Y", strtotime($data['created_at'])) ?>
        </p>

        <?php if ($data['image']): ?>
            <img src="/uploads/<?= htmlspecialchars($data['image']) ?>" alt="Article Image"
                 class="w-full max-h-96 object-cover rounded-lg mb-6 shadow-md">
        <?php endif; ?>

        <div class="text-gray-800 text-lg leading-relaxed whitespace-pre-line">
            <?= nl2br(htmlspecialchars($data['content'])) ?>
        </div>

        <div class="mt-8 flex justify-between items-center">
            <a href="my_articles.php"
               class="bg-gray-400 hover:bg-gray-500 text-white font-semibold py-2 px-6 rounded-lg shadow-md">
                ⬅ Back
            </a>

            <?php if ($canEdit): ?>
                <div class="space-x-3">
                    <a href="edit_article.php?id=<?= $data['id'] ?>"
                       class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-6 rounded-lg shadow-md">
                        ✏️ Edit
                    </a>
                </div>
            <?php elseif ($_SESSION['role'] === 'writer'): ?>
                <form action="request_edit.php" method="POST" class="inline">
                    <input type="hidden" name="article_id" value="<?= $data['id'] ?>">
                    <button type="submit"
                        class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 px-6 rounded-lg shadow-md">
                        🙋 Ask Permission to Edit
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include "templates/footer.php"; ?>
