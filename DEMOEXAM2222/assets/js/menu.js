document.addEventListener('DOMContentLoaded', function () {
    const buttons = document.querySelectorAll('[data-bs-toggle="collapse"]');

    buttons.forEach(function (button) {
        button.addEventListener('click', function () {
            const targetSelector = button.getAttribute('data-bs-target');
            const target = document.querySelector(targetSelector);

            if (target) {
                target.classList.toggle('show');
            }
        });
    });
});
