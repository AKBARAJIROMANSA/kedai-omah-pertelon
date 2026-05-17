(function () {
    function syncProductModalTopbarHeight() {
        var topbar = document.querySelector('.admin-mobile-topbar');
        var fallbackHeight = 64;

        if (!topbar) {
            document.documentElement.style.setProperty('--admin-mobile-topbar-height', fallbackHeight + 'px');
            return;
        }

        var topbarHeight = Math.max(Math.ceil(topbar.getBoundingClientRect().height || 0), fallbackHeight);
        document.documentElement.style.setProperty('--admin-mobile-topbar-height', topbarHeight + 'px');
    }

    function setProductModalState(isOpen) {
        if (isOpen) {
            document.body.classList.add('product-modal-open');
        } else {
            document.body.classList.remove('product-modal-open');
        }
    }

    function getCategoryKind() {
        var categorySelect = document.getElementById('categoryId');
        var selectedOption = categorySelect && categorySelect.options[categorySelect.selectedIndex];
        var categorySlug = (((selectedOption && selectedOption.dataset && selectedOption.dataset.slug) || '') + '').toLowerCase().trim();
        var categoryName = (((selectedOption && selectedOption.dataset && selectedOption.dataset.name) || '') + '').toLowerCase().trim();

        if (categorySlug === 'kopi' || categoryName === 'kopi') {
            return 'coffee';
        }

        if (categorySlug === 'makanan' || categoryName === 'makanan') {
            return 'food';
        }

        return 'other';
    }

    function toggleCoffeeTypeField() {
        var coffeeTypeWrapper = document.getElementById('coffeeTypeWrapper');
        var coffeeTypeInput = document.getElementById('coffeeType');
        if (!coffeeTypeWrapper || !coffeeTypeInput) {
            return;
        }

        var isCoffeeCategory = getCategoryKind() === 'coffee';
        coffeeTypeWrapper.style.display = isCoffeeCategory ? 'block' : 'none';
        coffeeTypeInput.required = isCoffeeCategory;
        if (!isCoffeeCategory) {
            coffeeTypeInput.value = '';
        }
    }

    function toggleFoodTypeField() {
        var foodTypeWrapper = document.getElementById('foodTypeWrapper');
        var foodTypeInput = document.getElementById('foodType');
        if (!foodTypeWrapper || !foodTypeInput) {
            return;
        }

        var isFoodCategory = getCategoryKind() === 'food';
        foodTypeWrapper.style.display = isFoodCategory ? 'block' : 'none';
        foodTypeInput.required = isFoodCategory;
        if (!isFoodCategory) {
            foodTypeInput.value = '';
        }
    }

    function syncProductEditLinksForMobile() {
        var isMobile = window.matchMedia('(max-width: 1023px)').matches;
        var editLinks = document.querySelectorAll('.js-product-edit-link[data-product-id]');

        editLinks.forEach(function (link) {
            var productId = link.getAttribute('data-product-id');
            if (!productId) {
                return;
            }

            if (isMobile) {
                link.setAttribute('href', 'product-form.php?action=edit&id=' + productId);
            } else {
                link.setAttribute('href', '?edit=' + productId);
            }
        });
    }

    function fillEditProductForm(editProduct) {
        if (window.matchMedia('(max-width: 1023px)').matches) {
            window.location.href = 'product-form.php?action=edit&id=' + editProduct.id;
            return;
        }

        syncProductModalTopbarHeight();
        document.getElementById('modalTitle').textContent = 'Edit Produk';
        document.getElementById('productId').value = editProduct.id || 0;
        document.getElementById('productName').value = editProduct.name || '';
        document.getElementById('categoryId').value = editProduct.category_id || '';
        document.getElementById('productPrice').value = editProduct.price || '';
        document.getElementById('productDescription').value = editProduct.description || '';
        document.getElementById('isFeatured').checked = Number(editProduct.is_featured) === 1;
        document.getElementById('isAvailable').checked = Number(editProduct.is_available) === 1;
        document.getElementById('existingImage').value = editProduct.image || '';
        document.getElementById('coffeeType').value = editProduct.coffee_type || '';
        document.getElementById('foodType').value = editProduct.food_type || '';

        toggleCoffeeTypeField();
        toggleFoodTypeField();

        var currentImageInfo = document.getElementById('currentImageInfo');
        if (currentImageInfo) {
            if (editProduct.image) {
                currentImageInfo.style.display = 'block';
                currentImageInfo.textContent = 'Gambar saat ini: ' + editProduct.image;
            } else {
                currentImageInfo.style.display = 'none';
                currentImageInfo.textContent = '';
            }
        }

        var productModal = document.getElementById('productModal');
        productModal.classList.add('show');
        setProductModalState(true);

        var modalContent = document.querySelector('#productModal .modal-content');
        if (modalContent) {
            modalContent.scrollTop = 0;
        }
    }

    window.openAddModal = function () {
        if (window.matchMedia('(max-width: 1023px)').matches) {
            window.location.href = 'product-form.php?action=add';
            return;
        }

        syncProductModalTopbarHeight();
        document.getElementById('modalTitle').textContent = 'Tambah Produk';
        document.getElementById('productForm').reset();
        document.getElementById('productId').value = '';
        document.getElementById('existingImage').value = '';
        document.getElementById('coffeeType').value = '';
        document.getElementById('foodType').value = '';
        toggleCoffeeTypeField();
        toggleFoodTypeField();

        var currentImageInfo = document.getElementById('currentImageInfo');
        if (currentImageInfo) {
            currentImageInfo.style.display = 'none';
            currentImageInfo.textContent = '';
        }

        var productModal = document.getElementById('productModal');
        productModal.classList.add('show');
        setProductModalState(true);

        var modalContent = document.querySelector('#productModal .modal-content');
        if (modalContent) {
            modalContent.scrollTop = 0;
        }
    };

    window.closeAddModal = function () {
        var productModal = document.getElementById('productModal');
        if (productModal) {
            productModal.classList.remove('show');
        }
        setProductModalState(false);
    };

    document.addEventListener('DOMContentLoaded', function () {
        var addButton = document.querySelector('.js-product-add');
        var closeButtons = document.querySelectorAll('.js-product-modal-close');
        var categoryId = document.getElementById('categoryId');
        var coffeeType = document.getElementById('coffeeType');
        var foodType = document.getElementById('foodType');
        var productModal = document.getElementById('productModal');

        if (addButton) {
            addButton.addEventListener('click', function () {
                window.openAddModal();
            });
        }

        closeButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                window.closeAddModal();
            });
        });

        if (categoryId) {
            categoryId.addEventListener('change', toggleCoffeeTypeField);
            categoryId.addEventListener('change', toggleFoodTypeField);
        }
        if (coffeeType) {
            coffeeType.addEventListener('change', function () {});
        }
        if (foodType) {
            foodType.addEventListener('change', function () {});
        }

        window.addEventListener('load', syncProductModalTopbarHeight);
        window.addEventListener('load', syncProductEditLinksForMobile);
        window.addEventListener('resize', syncProductModalTopbarHeight);
        window.addEventListener('resize', syncProductEditLinksForMobile);
        window.addEventListener('orientationchange', syncProductModalTopbarHeight);
        window.addEventListener('orientationchange', syncProductEditLinksForMobile);

        if (productModal) {
            productModal.addEventListener('click', function (e) {
                if (e.target === productModal) {
                    window.closeAddModal();
                }
            });
        }

        var pageConfig = document.getElementById('productsPageConfig');
        if (!pageConfig) {
            return;
        }

        var rawEditProduct = pageConfig.getAttribute('data-edit-product') || '';
        if (!rawEditProduct) {
            return;
        }

        try {
            var editProduct = JSON.parse(rawEditProduct);
            window.addEventListener('load', function () {
                fillEditProductForm(editProduct);
            });
        } catch (err) {
            console.warn('Invalid productsPageConfig data-edit-product JSON', err);
        }
    });
})();
