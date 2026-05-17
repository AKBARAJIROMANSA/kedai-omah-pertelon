// ===== SweetAlert2 Confirm =====
function confirmAction(el, message) {
    var e = window.event;
    if (e) e.preventDefault();

    Swal.fire({
        title: 'Konfirmasi Hapus',
        text: message,
        icon: 'warning',
        position: 'center',
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-trash-alt"></i> Ya, Hapus',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#e53935',
        cancelButtonColor: '#9e9e9e',
        reverseButtons: true,
        focusCancel: true,
    }).then(function(result) {
        if (result.isConfirmed) {
            if (el.tagName === 'A') {
                window.location.href = el.href;
            } else {
                var form = el.tagName === 'FORM' ? el : el.closest('form');
                if (form) form.submit();
            }
        }
    });
    return false;
}

document.addEventListener('DOMContentLoaded', function () {
    var body = document.body;
    var toggleButton = document.getElementById('adminSidebarToggle');
    var closeButton = document.getElementById('adminSidebarClose');
    var overlay = document.getElementById('adminOverlay');
    var sidebar = document.getElementById('adminSidebar');

    if (toggleButton && overlay && sidebar) {

    document.addEventListener('click', function (e) {
        var confirmLink = e.target.closest('.js-confirm-link[data-confirm-message]');
        if (!confirmLink) {
            return;
        }

        e.preventDefault();
        var message = confirmLink.getAttribute('data-confirm-message') || 'Yakin melanjutkan aksi ini?';
        confirmAction(confirmLink, message);
    });

    document.addEventListener('submit', function (e) {
        var confirmForm = e.target.closest('form.js-confirm-form[data-confirm-message]');
        if (!confirmForm) {
            return;
        }

        e.preventDefault();
        var message = confirmForm.getAttribute('data-confirm-message') || 'Yakin melanjutkan aksi ini?';
        confirmAction(confirmForm, message);
    });
        var setOpen = function (open) {
            body.classList.toggle('admin-sidebar-open', open);
            toggleButton.setAttribute('aria-expanded', open ? 'true' : 'false');
        };

        setOpen(false);

        toggleButton.addEventListener('click', function () {
            var isOpen = body.classList.contains('admin-sidebar-open');
            setOpen(!isOpen);
        });

        if (closeButton) {
            closeButton.addEventListener('click', function () {
                setOpen(false);
            });
        }

        overlay.addEventListener('click', function () {
            setOpen(false);
        });

        sidebar.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth < 1024) {
                    setOpen(false);
                }
            });
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth >= 1024) {
                setOpen(false);
            }
        });
    }
        // === AJAX submit for product form (add/edit) ===
        var productForm = document.getElementById('productForm');
        if (productForm) {
            productForm.addEventListener('submit', function (e) {
                e.preventDefault();
                var formData = new FormData(productForm);
                var submitBtn = productForm.querySelector('button[type="submit"]');
                if (submitBtn) submitBtn.disabled = true;

                fetch('products.php', {
                    method: 'POST',
                    body: formData
                })
                .then(function(response) { return response.text(); })
                .then(function(html) {
                    var isSuccess = html.includes('Produk berhasil diperbarui') || html.includes('Produk berhasil ditambahkan');
                    if (isSuccess) {
                        if (typeof closeAddModal === 'function') closeAddModal();
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Produk berhasil disimpan.',
                            timer: 1500,
                            showConfirmButton: false,
                            position: 'top-end',
                            toast: true
                        });
                        // Redirect ke daftar produk (tanpa parameter edit)
                        setTimeout(function() { window.location.href = 'products.php'; }, 1600);
                    } else {
                        var tempDiv = document.createElement('div');
                        tempDiv.innerHTML = html;
                        var errorMsg = tempDiv.querySelector('.bg-red-100, .alert-danger');
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            html: errorMsg ? errorMsg.innerHTML : 'Terjadi kesalahan. Cek data Anda.',
                            timer: 2500,
                            showConfirmButton: false,
                            position: 'top-end',
                            toast: true
                        });
                    }
                })
                .catch(function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Tidak dapat menghubungi server.',
                        timer: 2000,
                        showConfirmButton: false,
                        position: 'top-end',
                        toast: true
                    });
                })
                .finally(function() {
                    if (submitBtn) submitBtn.disabled = false;
                });
            });
        }
});
