<?php
require_once '../config/database.php';

if (isset($_GET['action'], $_GET['id'])) {
    $id = (int) $_GET['id'];
    $action = $_GET['action'];

    if ($action === 'approve') {
        $stmt = $pdo->prepare("UPDATE comments SET status = 'approved' WHERE id = ?");
        $stmt->execute([$id]);
    } elseif ($action === 'reject') {
        $stmt = $pdo->prepare("UPDATE comments SET status = 'rejected' WHERE id = ?");
        $stmt->execute([$id]);
    } elseif ($action === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM comments WHERE id = ?");
        $stmt->execute([$id]);
    }

    header("Location: comments.php");
    exit;
}

$comments = $pdo->query("
    SELECT c.*, p.title AS post_title 
    FROM comments c
    LEFT JOIN posts p ON c.post_id = p.id 
    ORDER BY c.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2"><i class="bi bi-chat-dots me-2"></i>Comments Management</h1>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">ID</th>
                            <th>Author</th>
                            <th>Comment Body</th>
                            <th>On Post</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th class="text-end pe-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($comments)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">No comments found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($comments as $comment): ?>
                                <tr>
                                    <td class="ps-3 text-muted">#<?= $comment['id']; ?></td>
                                    <td class="fw-bold"><?= htmlspecialchars($comment['name']); ?></td>
                                    <td class="text-wrap" style="max-width: 250px;">
                                        <small><?= htmlspecialchars($comment['comment']); ?></small>
                                    </td>
                                    <td>
                                        <span class="text-truncate d-inline-block" style="max-width: 150px;">
                                            <?= htmlspecialchars($comment['post_title'] ?? 'Deleted Post'); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php
                                        $badgeClass = 'bg-warning text-dark';
                                        if ($comment['status'] === 'approved')
                                            $badgeClass = 'bg-success';
                                        if ($comment['status'] === 'rejected')
                                            $badgeClass = 'bg-danger';
                                        ?>
                                        <span class="badge <?= $badgeClass; ?>">
                                            <?= ucfirst($comment['status']); ?>
                                        </span>
                                    </td>
                                    <td><small
                                            class="text-muted"><?= date('M d, Y', strtotime($comment['created_at'])); ?></small>
                                    </td>
                                    <td class="text-end pe-3">
                                        <div class="btn-group">
                                            <?php if ($comment['status'] !== 'approved'): ?>
                                                <a href="comments.php?action=approve&id=<?= $comment['id']; ?>"
                                                    class="btn btn-sm btn-outline-success" title="Approve">
                                                    <i class="bi bi-check-lg"></i>
                                                </a>
                                            <?php endif; ?>

                                            <?php if ($comment['status'] !== 'rejected'): ?>
                                                <a href="comments.php?action=reject&id=<?= $comment['id']; ?>"
                                                    class="btn btn-sm btn-outline-warning" title="Reject">
                                                    <i class="bi bi-x-lg"></i>
                                                </a>
                                            <?php endif; ?>

                                            <a href="comments.php?action=delete&id=<?= $comment['id']; ?>"
                                                class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Permanently delete this comment?')" title="Delete">
                                                <i class="bi bi-trash3"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>