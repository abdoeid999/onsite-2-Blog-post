<?php
require_once 'config/database.php';

$stmt = $pdo->query("
    SELECT p.*, c.name AS category_name 
    FROM posts p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.status = 'published' 
    ORDER BY p.created_at DESC
");
$posts = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Blog | Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .post-card { transition: transform 0.2s; border: none; }
        .post-card:hover { transform: translateY(-5px); }
        .post-image { height: 200px; object-fit: cover; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-journal-richtext me-2"></i>My Blog
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="admin/index.php">Admin Panel</a></li>
            </ul>
        </div>
    </div>
</nav>

<header class="py-5 bg-white border-bottom mb-4">
    <div class="container">
        <div class="text-center my-5">
            <h1 class="fw-bolder">Welcome to My Blog!</h1>
            <p class="lead mb-0">Discover the latest stories and insights</p>
        </div>
    </div>
</header>

<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <h2 class="pb-3 mb-4 border-bottom"><i class="bi bi-stars text-primary me-2"></i>Latest Posts</h2>
            
            <?php if (!$posts): ?>
                <div class="alert alert-info text-center py-5">
                    <i class="bi bi-info-circle fs-1 d-block mb-3"></i>
                    <h4>No posts found yet.</h4>
                    <p class="mb-0">Please check back later or visit the admin panel to add content.</p>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($posts as $post): ?>
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm post-card">
                            <?php if ($post['image']): ?>
                                <img src="uploads/<?= htmlspecialchars($post['image']); ?>" class="card-img-top post-image" alt="<?= htmlspecialchars($post['title']); ?>">
                            <?php else: ?>
                                <div class="bg-secondary text-white d-flex align-items-center justify-content-center post-image">
                                    <i class="bi bi-image fs-1"></i>
                                </div>
                            <?php endif; ?>
                            
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-2">
                                    <small class="text-primary fw-bold"><?= htmlspecialchars($post['category_name'] ?? 'General'); ?></small>
                                    <small class="text-muted"><?= date('M d, Y', strtotime($post['created_at'])); ?></small>
                                </div>
                                <h5 class="card-title fw-bold"><?= htmlspecialchars($post['title']); ?></h5>
                                <p class="card-text text-muted small">
                                    <?= mb_strimwidth(strip_tags($post['content']), 0, 100, "..."); ?>
                                </p>
                            </div>
                            <div class="card-footer bg-transparent border-0 pb-3">
                                <a href="post.php?id=<?= $post['id']; ?>" class="btn btn-outline-primary btn-sm w-100">Read More</a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<footer class="bg-dark text-white text-center py-4 mt-5">
    <div class="container">
        <p class="mb-0">&copy; <span id="year"></span> My Blog. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('year').textContent = window.Date ? new window.Date().getFullYear() : 2025;
</script>
</body>
</html>