<script>
    // ek form dui bar submit na hoy
    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (form.method.toLowerCase() !== 'post') return;
        if (form.dataset.sent) { e.preventDefault(); return; }
        form.dataset.sent = '1';
    });
</script>
@if (session('success'))
    <div class="alert alert-success d-flex align-items-center"><i class="bi bi-check-circle-fill fs-3 text-success me-3"></i>{{ session('success') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger d-flex align-items-center"><i class="bi bi-exclamation-triangle-fill fs-3 text-danger me-3"></i>{{ $errors->first() }}</div>
@endif
