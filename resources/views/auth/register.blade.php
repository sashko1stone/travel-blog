@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h2 class="mb-4">Реєстрація</h2>
            
            <form id="register-form" method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Ім'я</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Електронна пошта</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Пароль</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Підтвердження пароля</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                    <div id="password-error" class="text-danger mt-1" style="display: none; font-size: 0.875em;">
                        Паролі не співпадають
                    </div>
                </div>

                <button type="submit" id="submit-btn" class="btn btn-primary">Зареєструватися</button>
            </form>
        </div>
    </div>
</div>



<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('register-form');
    const password = document.getElementById('password');
    const confirm = document.getElementById('password_confirmation');
    const errorDiv = document.getElementById('password-error');

    function check() {
        // Перевіряємо збіг
        if (confirm.value.length > 0 && password.value !== confirm.value) {
            errorDiv.style.display = 'block'; // Показуємо текст "Паролі не співпадають"
            confirm.classList.add('is-invalid'); // Робить рамку червоною
        } else {
            errorDiv.style.display = 'none';
            confirm.classList.remove('is-invalid');
        }
    }

    // Слухаємо введення в реальному часі
    password.addEventListener('input', check);
    confirm.addEventListener('input', check);

    // Блокуємо відправку, якщо є помилка
    form.addEventListener('submit', function (e) {
        if (password.value !== confirm.value) {
            e.preventDefault(); // Зупиняє перезавантаження сторінки
            check();
            alert('Паролі повинні співпадати для реєстрації!');
        }
    });
});
</script>
@endsection