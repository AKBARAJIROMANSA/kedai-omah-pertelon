document.addEventListener('DOMContentLoaded', function () {
    var isDesktop = function () { return window.matchMedia('(min-width: 1024px)').matches; };
    var modal = document.getElementById('testimonialsModal');
    var addLinks = document.querySelectorAll('.js-testi-add-link');
    var editLinks = document.querySelectorAll('.js-testi-edit-link');

    if (!modal) {
        return;
    }

    var form = document.getElementById('testimonialsModalForm');
    var title = document.getElementById('testimonialsModalTitle');
    var submitBtn = document.getElementById('testimonialsModalSubmit');
    var roleInput = document.getElementById('testimonialsModalRole');
    var nameInput = document.getElementById('testimonialsModalName');
    var ratingInput = document.getElementById('testimonialsModalRating');
    var messageInput = document.getElementById('testimonialsModalMessage');
    var imageInput = document.getElementById('testimonialsModalImage');
    var imageInfo = document.getElementById('testimonialsCurrentImageInfo');
    var closeBtn = document.getElementById('testimonialsModalClose');
    var cancelBtn = document.getElementById('testimonialsModalCancel');

    var openModal = function () {
        document.body.classList.add('product-modal-open');
        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');
        var modalContent = modal.querySelector('.modal-content');
        if (modalContent) {
            modalContent.scrollTop = 0;
        }
    };

    var closeModal = function () {
        document.body.classList.remove('product-modal-open');
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
    };

    var setAddMode = function () {
        title.textContent = 'Tambah Testimonial';
        submitBtn.innerHTML = '<i class="fas fa-save mr-2"></i>Tambah Testimonial';
        form.action = '?action=add';
        form.reset();
        roleInput.value = 'Google Maps Review';
        ratingInput.value = '5';
        imageInfo.classList.add('hidden');
        imageInfo.textContent = '';
    };

    var setEditMode = function (data) {
        title.textContent = 'Edit Testimonial';
        submitBtn.innerHTML = '<i class="fas fa-save mr-2"></i>Simpan Perubahan';
        form.action = '?action=update&id=' + data.id;
        nameInput.value = data.name || '';
        roleInput.value = data.role || 'Google Maps Review';
        ratingInput.value = data.rating || '5';
        messageInput.value = data.message || '';
        imageInput.value = '';

        if (data.image) {
            imageInfo.classList.remove('hidden');
            imageInfo.textContent = 'Foto saat ini: ' + data.image + '. Upload baru untuk mengganti.';
        } else {
            imageInfo.classList.add('hidden');
            imageInfo.textContent = '';
        }
    };

    addLinks.forEach(function (addLink) {
        addLink.addEventListener('click', function (e) {
            if (!isDesktop()) {
                return;
            }
            e.preventDefault();
            setAddMode();
            openModal();
        });
    });

    editLinks.forEach(function (link) {
        link.addEventListener('click', function (e) {
            if (!isDesktop()) {
                return;
            }
            e.preventDefault();
            setEditMode({
                id: link.dataset.id,
                name: link.dataset.name,
                role: link.dataset.role,
                message: link.dataset.message,
                rating: link.dataset.rating,
                image: link.dataset.image
            });
            openModal();
        });
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', closeModal);
    }

    if (cancelBtn) {
        cancelBtn.addEventListener('click', closeModal);
    }

    modal.addEventListener('click', function (e) {
        if (e.target === modal) {
            closeModal();
        }
    });
});
