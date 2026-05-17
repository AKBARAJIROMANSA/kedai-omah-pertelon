document.addEventListener('DOMContentLoaded', function () {
    var phoneInput = document.getElementById('phoneInput');
    var waInput = document.getElementById('waInput');

    if (phoneInput && waInput) {
        phoneInput.addEventListener('input', function () {
            waInput.value = phoneInput.value;
        });
    }
});
