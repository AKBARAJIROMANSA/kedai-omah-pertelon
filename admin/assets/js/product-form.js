function getFormCategoryKind() {
    var categorySelect = document.getElementById('formCategoryId');
    if (!categorySelect) {
        return 'other';
    }

    var selectedOption = categorySelect.options[categorySelect.selectedIndex];
    var categorySlug = ((selectedOption && selectedOption.dataset && selectedOption.dataset.slug) || '').toLowerCase().trim();
    var categoryName = ((selectedOption && selectedOption.dataset && selectedOption.dataset.name) || '').toLowerCase().trim();

    if (categorySlug === 'kopi' || categoryName === 'kopi') {
        return 'coffee';
    }

    if (categorySlug === 'makanan' || categoryName === 'makanan') {
        return 'food';
    }

    return 'other';
}

function toggleFormTypeFields() {
    var categoryKind = getFormCategoryKind();

    var coffeeWrapper = document.getElementById('formCoffeeTypeWrapper');
    var coffeeInput = document.getElementById('formCoffeeType');
    var isCoffeeCategory = categoryKind === 'coffee';
    if (coffeeWrapper && coffeeInput) {
        coffeeWrapper.style.display = isCoffeeCategory ? 'block' : 'none';
        coffeeInput.required = isCoffeeCategory;
        if (!isCoffeeCategory) {
            coffeeInput.value = '';
        }
    }

    var foodWrapper = document.getElementById('formFoodTypeWrapper');
    var foodInput = document.getElementById('formFoodType');
    var isFoodCategory = categoryKind === 'food';
    if (foodWrapper && foodInput) {
        foodWrapper.style.display = isFoodCategory ? 'block' : 'none';
        foodInput.required = isFoodCategory;
        if (!isFoodCategory) {
            foodInput.value = '';
        }
    }
}

document.addEventListener('DOMContentLoaded', function () {
    var categorySelect = document.getElementById('formCategoryId');
    if (!categorySelect) {
        return;
    }

    categorySelect.addEventListener('change', toggleFormTypeFields);
    toggleFormTypeFields();
});
