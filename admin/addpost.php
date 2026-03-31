<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../config/database.php';

// جلب الأقسام لعرضها في القائمة المنسدلة
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $content     = trim($_POST['content'] ?? '');
    $category_id = intval($_POST['category_id'] ?? 0);
    $status      = $_POST['status'] ?? 'draft';

    $image_name = ''; 
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../uploads/';
        
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $image_name = time() . '_' . uniqid() . '.' . $file_extension;
        $target_path = $upload_dir . $image_name;

        move_uploaded_file($_FILES['image']['tmp_name'], $target_path);
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO posts (title, content, image, category_id, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$title, $content, $image_name, $category_id, $status]);

        header("Location: posts.php?success=1");
        exit;
    } catch (PDOException $e) {
        die("Database Error: " . $e->getMessage());
    }
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Add New Post</h1>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="addpost.php" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label fw-bold">Post Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Category</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id']; ?>"><?= htmlspecialchars($cat['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Status</label>
                        <select name="status" class="form-select">
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Featured Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Content</label>
                    <textarea name="content" class="form-control" rows="10" required></textarea>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary px-5">Save Post</button>
                </div>
            </form>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>