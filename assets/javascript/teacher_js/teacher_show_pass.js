const toggleBtn = document.getElementById('showpass-btn');
const passwordInput = document.getElementById('password');

toggleBtn.addEventListener('click', () => {
    const isPassword = passwordInput.type === 'password';
    passwordInput.type = isPassword ? 'text' : 'password';
    toggleBtn.textContent = isPassword ? 'Hide Password' : 'Show Password';
});
