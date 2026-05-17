document.addEventListener('DOMContentLoaded', function () {
    var isDesktop = function () { return window.matchMedia('(min-width: 1024px)').matches; };
    var modal = document.getElementById('instagramModal');
    var addLink = document.querySelector('.js-ig-add-link');
    var editLinks = document.querySelectorAll('.js-ig-edit-link');

    if (!modal) {
        return;
    }

    var form = document.getElementById('instagramModalForm');
    var title = document.getElementById('instagramModalTitle');
    var submitBtn = document.getElementById('instagramModalSubmit');
    var permalinkInput = document.getElementById('instagramModalPermalink');
    var sortOrderInput = document.getElementById('instagramModalSortOrder');
    var closeBtn = document.getElementById('instagramModalClose');
    var cancelBtn = document.getElementById('instagramModalCancel');

    var openModal = function () {
        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');
    };

    var closeModal = function () {
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
    };

    var setAddMode = function () {
        title.textContent = 'Tambah Postingan Instagram';
        submitBtn.innerHTML = '<i class="fas fa-save mr-2"></i>Tambah Postingan';
        form.action = '?action=add';
        form.reset();
        sortOrderInput.value = '0';
    };

    var setEditMode = function (data) {
        title.textContent = 'Edit Postingan Instagram';
        submitBtn.innerHTML = '<i class="fas fa-save mr-2"></i>Simpan Perubahan';
        form.action = '?action=update&id=' + data.id;
        permalinkInput.value = data.permalink || '';
        sortOrderInput.value = data.sortOrder || '0';
    };

    if (addLink) {
        addLink.addEventListener('click', function (e) {
            if (!isDesktop()) {
                return;
            }
            e.preventDefault();
            setAddMode();
            openModal();
        });
    }

    editLinks.forEach(function (link) {
        link.addEventListener('click', function (e) {
            if (!isDesktop()) {
                return;
            }
            e.preventDefault();
            setEditMode({
                id: link.dataset.id,
                permalink: link.dataset.permalink,
                sortOrder: link.dataset.sortOrder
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
