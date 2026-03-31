<?php
require_once '../config/database.php';

if (isset($_GET['del_id'])) {
    $del_id = intval($_GET['del_id']);
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->execute([$del_id]);
    header("Location: posts.php");
    exit;
}

$stmt = $pdo->query("
    SELECT p.*, c.name AS category_name
    FROM posts p
    LEFT JOIN categories c ON p.category_id = c.id
    ORDER BY p.created_at DESC
");
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div
        class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2"><i class="bi bi-file-earmark-richtext me-2"></i>Posts</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="addpost.php" class="btn btn-primary shadow-sm">
                <i class="bi bi-plus-lg"></i> Add New Post
            </a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">ID</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Views</th>
                            <th>Date</th>
                            <th class="text-end pe-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($posts)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">No posts found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($posts as $post): ?>
                                <tr>
                                    <td class="ps-3 text-muted">#<?= $post['id']; ?></td>
                                    <td>
                                        <span class="fw-bold text-dark d-block"><?= htmlspecialchars($post['title']); ?></span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info text-dark opacity-75">
                                            <?= htmlspecialchars($post['category_name'] ?? 'Uncategorized'); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($post['status'] == 'published'): ?>
                                            <span
                                                class="badge bg-success-subtle text-success border border-success-subtle">Published</span>
                                        <?php else: ?>
                                            <span
                                                class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Draft</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <small class="text-muted"><i
                                                class="bi bi-eye me-1"></i><?= number_format($post['views']); ?></small>
                                    </td>
                                    <td>
                                        <small><?= date('M d, Y', strtotime($post['created_at'])); ?></small>
                                    </td>
                                    <td class="text-end pe-3">
                                        <div class="btn-group">
                                            <a href="edit_post.php?id=<?= $post['id']; ?>"
                                                class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="posts.php?del_id=<?= $post['id']; ?>" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Are you sure you want to delete this post?')">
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