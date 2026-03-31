<?php
require_once 'config/database.php';

$post_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'], $_POST['email'], $_POST['comment'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $comment = trim($_POST['comment']);

    if (!empty($name) && !empty($email) && !empty($comment)) {
        $stmt = $pdo->prepare("INSERT INTO comments (post_id, name, email, comment) VALUES (?, ?, ?, ?)");
        $stmt->execute([$post_id, $name, $email, $comment]);
        header("Location: post.php?id=" . $post_id . "&msg=submitted");
        exit;
    }
}

$stmt = $pdo->prepare("
    SELECT p.*, c.name AS category_name 
    FROM posts p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.id = ? AND p.status = 'published'
");
$stmt->execute([$post_id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    header("Location: index.php");
    exit;
}

$pdo->prepare("UPDATE posts SET views = views + 1 WHERE id = ?")->execute([$post_id]);

$stmt = $pdo->prepare("SELECT * FROM comments WHERE post_id = ? AND status = 'approved' ORDER BY created_at DESC");
$stmt->execute([$post_id]);
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($post['title']); ?> | My Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .post-container { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 2px 15px rgba(0,0,0,0.05); }
        .comment-box { background: #f1f3f5; border-radius: 8px; border: none; }
        .post-content { line-height: 1.8; font-size: 1.1rem; color: #333; }
        .post-img { width: 100%; max-height: 500px; object-fit: cover; border-radius: 10px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-5">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">My Blog</a>
        <a href="index.php" class="btn btn-outline-light btn-sm"><i class="bi bi-arrow-left"></i> Back to Home</a>
    </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <article class="post-container mb-5">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active text-primary"><?= htmlspecialchars($post['category_name'] ?? 'General'); ?></li>
                    </ol>
                </nav>

                <h1 class="display-5 fw-bold mb-3"><?= htmlspecialchars($post['title']); ?></h1>
                
                <div class="d-flex align-items-center text-muted mb-4">
                    <span class="me-3"><i class="bi bi-calendar3 me-1"></i> <?= date('M d, Y', strtotime($post['created_at'])); ?></span>
                    <span class="me-3"><i class="bi bi-eye me-1"></i> <?= number_format($post['views'] + 1); ?> views</span>
                </div>

                <?php if ($post['image']): ?>
                    <img src="uploads/<?= htmlspecialchars($post['image']); ?>" class="post-img mb-4 shadow-sm" alt="<?= htmlspecialchars($post['title']); ?>">
                <?php endif; ?>

                <div class="post-content mb-5">
                    <?= nl2br(htmlspecialchars($post['content'])); ?>
                </div>

                <hr class="my-5">

                <section id="comments-section">
                    <h3 class="fw-bold mb-4"><i class="bi bi-chat-left-text me-2"></i>Comments (<?= count($comments); ?>)</h3>

                    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'submitted'): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            Thank you! Your comment is awaiting approval.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <div class="card border-0 bg-light mb-5">
                        <div class="card-body p-4">
                            <h5 class="mb-3">Leave a Reply</h5>
                            <form method="POST">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="email" name="email" class="form-control" placeholder="Email Address" required>
                                    </div>
                                    <div class="col-12">
                                        <textarea name="comment" class="form-control" rows="4" placeholder="Join the discussion..." required></textarea>
                                    </div>
                                    <div class="col-12">
                                        <button class="btn btn-primary px-4">Post Comment</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="comments-list">
                        <?php if (empty($comments)): ?>
                            <p class="text-muted italic">No approved comments yet. Be the first to share your thoughts!</p>
                        <?php else: ?>
                            <?php foreach ($comments as $comment): ?>
                                <div class="d-flex mb-4">
                                    <div class="flex-shrink-0">
                                        <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="bi bi-person fs-4"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <div class="comment-box p-3">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <h6 class="fw-bold mb-0"><?= htmlspecialchars($comment['name']); ?></h6>
                                                <small class="text-muted"><?= date('M d, Y', strtotime($comment['created_at'])); ?></small>
                                            </div>
                                            <p class="mb-0 text-secondary"><?= nl2br(htmlspecialchars($comment['comment'])); ?></p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </section>
            </article>
        </div>
    </div>
</div>

<footer class="bg-dark text-white text-center py-4 mt-auto">
    <p class="mb-0">&copy; <?= date('Y'); ?> My Blog. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>