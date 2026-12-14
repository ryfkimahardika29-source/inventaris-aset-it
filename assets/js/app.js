// Konfirmasi sebelum form dengan atribut data-confirm dikirim (misalnya tombol hapus).
document.addEventListener('submit', function (event) {
    const pesan = event.target.dataset.confirm;
    if (pesan && !window.confirm(pesan)) {
        event.preventDefault();
    }
});

// Aktifkan tooltip Bootstrap.
document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
    new bootstrap.Tooltip(el);
});
