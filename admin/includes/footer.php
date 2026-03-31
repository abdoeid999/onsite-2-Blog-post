<footer class="bg-dark text-white text-center py-3 mt-4">
        <div class="container">
            <p class="mb-0">&copy; <span id="currentYear"></span> PHP Blog Dashboard</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.getElementById('year').textContent = window.Date ? new window.Date().getFullYear() : 2025;
</script>
</body>
</html>