<footer class="bg-white border-top py-3 px-4 mt-auto small text-muted">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
            <div>&copy; 2026 <strong>ARD'S Coffee POS</strong> — Kelompok 3 (Pemrograman Web).</div>
            <div>Framework CodeIgniter 4 & Bootstrap 5</div>
        </div>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Preview foto menu sebelum di-upload
    function previewMenuImage(input) {
        const preview = document.getElementById('imgPreview');
        if (preview && input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
</body>
</html>