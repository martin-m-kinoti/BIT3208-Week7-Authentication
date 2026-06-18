</div><!-- /.container-fluid -->

<footer class="bg-dark text-light text-center py-3 mt-5">
    <small><i class="fas fa-database me-1"></i> BIT3208 Week 6 &mdash; CRUD Systems &copy; <?= date('Y') ?> | PHP &amp; MySQL via XAMPP</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Auto-dismiss flash alerts after 4 s
document.querySelectorAll('.alert-auto-dismiss').forEach(function (el) {
    setTimeout(function () {
        var a = bootstrap.Alert.getOrCreateInstance(el);
        if (a) a.close();
    }, 4000);
});

// Bootstrap 5 client-side form validation
(function () {
    'use strict';
    document.querySelectorAll('.needs-validation').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
})();
</script>
</body>
</html>
