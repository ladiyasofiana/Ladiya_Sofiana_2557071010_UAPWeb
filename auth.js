function tampilForm(mode) {
    document.getElementById('loginForm').classList.toggle('hidden', mode !== 'login');
    document.getElementById('registerForm').classList.toggle('hidden', mode !== 'register');
    document.querySelectorAll('.auth-switch button').forEach(function (button) {
        button.classList.remove('active');
    });
    document.querySelector('.auth-switch button' + (mode === 'login' ? ':first-child' : ':last-child')).classList.add('active');
}
