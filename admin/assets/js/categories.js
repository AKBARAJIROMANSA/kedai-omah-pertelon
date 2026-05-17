(function () {
    var slugTouched = false;

    function makeSlug(str) {
        return str.toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .trim()
            .replace(/[\s]+/g, '-')
            .replace(/-+/g, '-')
            .replace(/^-|-$/g, '');
    }

    window.autoFillSlug = function () {
        if (slugTouched) {
            return;
        }
        var nameInput = document.getElementById('catName');
        var slugInput = document.getElementById('catSlug');
        if (!nameInput || !slugInput) {
            return;
        }
        slugInput.value = makeSlug(nameInput.value);
    };

    window.openAddModal = function () {
        if (window.matchMedia('(max-width: 1023px)').matches) {
            window.location.href = 'category-form.php?action=add';
            return;
        }

        slugTouched = false;
        document.getElementById('modalTitle').textContent = 'Tambah Kategori';
        document.getElementById('categoryForm').reset();
        document.getElementById('categoryId').value = '';
        document.getElementById('catOrder').value = '0';
        document.getElementById('categoryModal').classList.add('show');
    };

    window.openEditModal = function (cat) {
        if (window.matchMedia('(max-width: 1023px)').matches) {
            window.location.href = 'category-form.php?action=edit&id=' + cat.id;
            return;
        }

        slugTouched = true;
        document.getElementById('modalTitle').textContent = 'Edit Kategori';
        document.getElementById('categoryId').value = cat.id;
        document.getElementById('catName').value = cat.name || '';
        document.getElementById('catSlug').value = cat.slug || '';
        document.getElementById('catIcon').value = cat.icon || '';
        document.getElementById('catDescription').value = cat.description || '';
        document.getElementById('catOrder').value = cat.display_order || 0;
        document.getElementById('categoryModal').classList.add('show');
    };

    window.closeModal = function () {
        document.getElementById('categoryModal').classList.remove('show');
    };

    document.addEventListener('DOMContentLoaded', function () {
        var addButton = document.querySelector('.js-category-add');
        var editButtons = document.querySelectorAll('.js-category-edit');
        var closeButtons = document.querySelectorAll('.js-category-modal-close');
        var nameInput = document.getElementById('catName');
        var slugInput = document.getElementById('catSlug');
        var modal = document.getElementById('categoryModal');

        if (addButton) {
            addButton.addEventListener('click', function () {
                window.openAddModal();
            });
        }

        if (nameInput) {
            nameInput.addEventListener('input', function () {
                window.autoFillSlug();
            });
        }

        editButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                var rawCategory = button.getAttribute('data-category') || '';
                if (!rawCategory) {
                    return;
                }
                try {
                    var categoryData = JSON.parse(rawCategory);
                    window.openEditModal(categoryData);
                } catch (err) {
                    console.warn('Invalid category JSON in data-category', err);
                }
            });
        });

        closeButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                window.closeModal();
            });
        });

        if (slugInput) {
            slugInput.addEventListener('input', function () {
                slugTouched = this.value !== '';
            });
        }

        if (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) {
                    window.closeModal();
                }
            });
        }

        var pageConfig = document.getElementById('categoriesPageConfig');
        if (!pageConfig) {
            return;
        }

        var rawEditCategory = pageConfig.getAttribute('data-edit-category') || '';
        if (!rawEditCategory) {
            return;
        }

        try {
            var editCategory = JSON.parse(rawEditCategory);
            window.addEventListener('load', function () {
                if (window.matchMedia('(max-width: 1023px)').matches) {
                    window.location.href = 'category-form.php?action=edit&id=' + editCategory.id;
                    return;
                }
                window.openEditModal(editCategory);
            });
        } catch (err) {
            console.warn('Invalid categoriesPageConfig data-edit-category JSON', err);
        }
    });
})();
