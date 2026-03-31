<?php
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (!empty($name)) {
        $stmt = $pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        $stmt->execute([$name, $description]);
        header("Location: categories.php");
        exit;
    }
}

if (isset($_GET['del_id'])) {
    $del_id = intval($_GET['del_id']);
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$del_id]);
    header("Location: categories.php");
    exit;
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY id DESC")->fetchAll();

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">
            <i class="bi bi-tags text-primary"></i> Categories Management
        </h1>
    </div>

    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-white fw-bold">Add New Category</div>
        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Category Name *</label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. Technology" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Description</label>
                    <input type="text" name="description" class="form-control" placeholder="Brief description...">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-primary w-100" name="add_category">
                        <i class="bi bi-plus-lg"></i> Add
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white fw-bold">All Categories</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">ID</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Created At</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($categories)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No categories found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($categories as $cat): ?>
                                <tr>
                                    <td class="ps-3 text-muted">#<?= htmlspecialchars($cat['id']); ?></td>
                                    <td class="fw-semibold"><?= htmlspecialchars($cat['name']); ?></td>
                                    <td class="text-muted"><?= htmlspecialchars($cat['description'] ?: '---'); ?></td>
                                    <td><span
                                            class="badge bg-light text-dark border"><?= date('M d, Y', strtotime($cat['created_at'])); ?></span>
                                    </td>
                                    <td class="text-center">
                                        <a href="?del_id=<?= $cat['id']; ?>" class="btn btn-outline-danger btn-sm"
                                            onclick="return confirm('Are you sure you want to delete this category?')">
                                            <i class="bi bi-trash3"></i>
                                        </a>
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