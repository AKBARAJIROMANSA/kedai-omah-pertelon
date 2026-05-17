document.addEventListener('DOMContentLoaded', function () {
    var isDesktop = function () { return window.matchMedia('(min-width: 1024px)').matches; };
    var modal = document.getElementById('tiktokModal');
    var addLinks = document.querySelectorAll('.js-tt-add-link');
    var editLinks = document.querySelectorAll('.js-tt-edit-link');
    var pageConfig = document.getElementById('tiktokPageConfig');

    if (!modal) {
        return;
    }

    var form = document.getElementById('tiktokModalForm');
    var title = document.getElementById('tiktokModalTitle');
    var submitBtn = document.getElementById('tiktokModalSubmit');
    var permalinkInput = document.getElementById('tiktokModalPermalink');
    var sortOrderInput = document.getElementById('tiktokModalSortOrder');
    var closeBtn = document.getElementById('tiktokModalClose');
    var cancelBtn = document.getElementById('tiktokModalCancel');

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
        title.textContent = 'Tambah Postingan TikTok';
        submitBtn.innerHTML = '<i class="fas fa-save mr-2"></i>Tambah Postingan';
        form.action = '?action=add';
        form.reset();
        sortOrderInput.value = '0';
    };

    var setEditMode = function (data) {
        title.textContent = 'Edit Postingan TikTok';
        submitBtn.innerHTML = '<i class="fas fa-save mr-2"></i>Simpan Perubahan';
        form.action = '?action=update&id=' + data.id;
        permalinkInput.value = data.permalink || '';
        sortOrderInput.value = data.sortOrder || '0';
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

    if (isDesktop()) {
        var params = new URLSearchParams(window.location.search);
        var modalMode = params.get('modal') || params.get('action');

        if (modalMode === 'add') {
            setAddMode();
            openModal();
            if (params.get('modal') === 'add') {
                window.history.replaceState({}, '', 'tiktok.php');
            }
        }

        if (modalMode === 'edit') {
            var targetId = params.get('id');
            if (targetId) {
                var targetLink = document.querySelector('.js-tt-edit-link[data-id="' + targetId + '"]');
                if (targetLink) {
                    setEditMode({
                        id: targetLink.dataset.id,
                        permalink: targetLink.dataset.permalink,
                        sortOrder: targetLink.dataset.sortOrder
                    });
                    openModal();
                    if (params.get('modal') === 'edit') {
                        window.history.replaceState({}, '', 'tiktok.php');
                    }
                }
            }
        }
    }

    if (pageConfig && isDesktop()) {
        var action = pageConfig.getAttribute('data-action') || 'list';
        var editId = parseInt(pageConfig.getAttribute('data-edit-id') || '0', 10);
        if (action !== 'list') {
            var target = action === 'edit' && editId > 0
                ? 'tiktok.php?modal=edit&id=' + editId
                : 'tiktok.php?modal=add';
            window.location.replace(target);
        }
    }
});
