document.addEventListener('DOMContentLoaded', function () {
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('password_confirmation');
    const errorDiv = document.getElementById('password-error');
    const registerForm = document.getElementById('register-form');

    function validate() {
        if (confirmPassword.value.length > 0 && password.value !== confirmPassword.value) {
            // Показуємо помилку
            errorDiv.style.display = 'block';
            confirmPassword.classList.add('is-invalid'); 
        } else {
            // Приховуємо помилку
            errorDiv.style.display = 'none';
            confirmPassword.classList.remove('is-invalid');
            if (confirmPassword.value.length > 0) {
                confirmPassword.classList.add('is-valid');
            }
        }
    }

    // Перевірка при кожному введенні символу
    confirmPassword.addEventListener('input', validate);
    password.addEventListener('input', validate);

    // Заборона відправки форми, якщо паролі різні
    registerForm.addEventListener('submit', function (e) {
        if (password.value !== confirmPassword.value) {
            e.preventDefault();
            validate();
        }
    });
});