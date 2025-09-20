<?php
session_start();
require_once "core/Notification.php";
require_once "core/Article.php";
require_once "config/dbConfig.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'writer') {
    header("Location: login.php");
    exit;
}

try {
    $pdo = new PDO(
        "mysql:host=" . $dbConfig['host'] . ";dbname=" . $dbConfig['dbname'],
        $dbConfig['user'],
        $dbConfig['pass'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

$notification = new Notification(
    $dbConfig['host'],
    $dbConfig['dbname'],
    $dbConfig['user'],
    $dbConfig['pass']
);

if (isset($_GET['action'], $_GET['id'])) {
    $requestId = $_GET['id'];
    $action = $_GET['action'];

    $stmt = $pdo->prepare("
        SELECT er.*, u.username AS requester_name, a.title, a.author_id
        FROM edit_requests er
        JOIN users u ON er.requester_id = u.id
        JOIN articles a ON er.article_id = a.id
        WHERE er.id = ? AND a.author_id = ?
    ");
    $stmt->execute([$requestId, $_SESSION['user_id']]);
    $request = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($request) {
        if ($action === "approve") {
            $pdo->prepare("UPDATE edit_requests SET status = 'Approved' WHERE id = ?")
                ->execute([$requestId]);

            $pdo->prepare("INSERT INTO shared_articles (article_id, user_id) VALUES (?, ?)")
                ->execute([$request['article_id'], $request['requester_id']]);

            $notification->send(
                $request['requester_id'],
                "✅ Your request to edit the article '{$request['title']}' was approved!"
            );

            $_SESSION['message'] = "Request approved successfully!";
        } elseif ($action === "reject") {
            $pdo->prepare("UPDATE edit_requests SET status = 'Rejected' WHERE id = ?")
                ->execute([$requestId]);

            $notification->send(
                $request['requester_id'],
                "❌ Your request to edit the article '{$request['title']}' was rejected."
            );

            $_SESSION['message'] = "Request rejected.";
        }
    }

    header("Location: edit_requests.php");
    exit;
}

$stmt = $pdo->prepare("
    SELECT er.*, u.username AS requester_name, a.title
    FROM edit_requests er
    JOIN users u ON er.requester_id = u.id
    JOIN articles a ON er.article_id = a.id
    WHERE a.author_id = ?
    ORDER BY er.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include "templates/header.php"; ?>
<div class="min-h-screen bg-gradient-to-r from-pink-200 via-yellow-200 to-blue-200 p-6">
    <div class="bg-white shadow-xl rounded-2xl p-6 max-w-5xl mx-auto">
        <h1 class="text-3xl font-bold text-blue-700 mb-6 text-center">
            ✉️ Edit Requests for Your Articles
        </h1>

        <?php if (isset($_SESSION['message'])): ?>
            <p class="mb-4 text-center text-green-600 font-semibold">
                <?= $_SESSION['message']; unset($_SESSION['message']); ?>
            </p>
        <?php endif; ?>

        <table class="w-full border border-gray-300 rounded-lg overflow-hidden text-center">
            <thead class="bg-blue-500 text-white">
                <tr>
                    <th class="px-4 py-2">Article Title</th>
                    <th class="px-4 py-2">Requester</th>
                    <th class="px-4 py-2">Requested At</th>
                    <th class="px-4 py-2">Status</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($requests)): ?>
                    <?php foreach ($requests as $req): ?>
                        <?php $status = trim($req['status']); ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-2 font-semibold text-left"><?= htmlspecialchars($req['title']) ?></td>
                            <td class="px-4 py-2"><?= htmlspecialchars($req['requester_name']) ?></td>
                            <td class="px-4 py-2"><?= date("F j, Y g:i A", strtotime($req['created_at'])) ?></td>
                            <td class="px-4 py-2 font-medium
                                <?= $status === 'Approved' ? 'text-green-600' : ($status === 'Rejected' ? 'text-red-600' : 'text-yellow-600') ?>">
                                <?= htmlspecialchars($status) ?>
                            </td>
                            <td class="px-4 py-2 space-x-2">
                                <?php if (strcasecmp($status, 'Pending') === 0): ?>
                                    <a href="edit_requests.php?action=approve&id=<?= $req['id'] ?>"
                                       class="bg-green-500 hover:bg-green-600 text-white py-1 px-3 rounded-lg shadow">
                                        ✅ Approve
                                    </a>
                                    <a href="edit_requests.php?action=reject&id=<?= $req['id'] ?>"
                                       class="bg-red-500 hover:bg-red-600 text-white py-1 px-3 rounded-lg shadow"
                                       onclick="return confirm('Reject this request?');">
                                        ❌ Reject
                                    </a>
                                <?php else: ?>
                                    <span class="text-gray-500">No actions</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 text-gray-500">
                            No requests found.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include "templates/footer.php"; ?>
