<nav class="col-md-3 col-lg-2 d-md-block bg-white sidebar border-end min-vh-100 shadow-sm">
    <div class="position-sticky pt-3">

        <h6 class="sidebar-heading px-3 mb-2 text-muted text-uppercase fw-bold" style="font-size: 0.75rem;">
            Main Menu
        </h6>
        <ul class="nav flex-column mb-3">
            <li class="nav-item">
                <a class="nav-link active py-2 px-3 text-primary fw-semibold" href="index.php">
                    <i class="bi bi-house-door me-2"></i> Dashboard
                </a>
            </li>
        </ul>

        <h6 class="sidebar-heading px-3 mb-2 text-muted text-uppercase fw-bold" style="font-size: 0.75rem;">
            Content Management
        </h6>
        <ul class="nav flex-column mb-3">
            <li class="nav-item">
                <a class="nav-link py-2 px-3 text-dark hover-link" href="posts.php">
                    <i class="bi bi-file-earmark-post me-2 text-secondary"></i> Posts
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link py-2 px-3 text-dark hover-link" href="categories.php">
                    <i class="bi bi-tags me-2 text-secondary"></i> Categories
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link py-2 px-3 text-dark hover-link" href="comments.php">
                    <i class="bi bi-chat-left-dots me-2 text-secondary"></i> Comments
                </a>
            </li>
        </ul>

        <h6 class="sidebar-heading px-3 mb-2 text-muted text-uppercase fw-bold" style="font-size: 0.75rem;">
            Public Access
        </h6>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link py-2 px-3 text-dark hover-link" href="../index.php" target="_blank">
                    <i class="bi bi-arrow-up-right-square me-2 text-success"></i> View Site
                </a>
            </li>
        </ul>

    </div>
</nav>

<style>
    .nav-link {
        transition: all 0.2s ease;
        border-radius: 5px;
        margin: 0 10px;
    }
    .nav-link:hover {
        background-color: #f8f9fa;
        color: #0d6efd !important;
    }
    .nav-link.active {
        background-color: #e7f1ff;
        color: #0d6efd !important;
    }
</style>