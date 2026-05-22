document.addEventListener('DOMContentLoaded', () => {
    // Login form
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            
            const btn = loginForm.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.textContent = 'جاري التحميل...';
            
            const res = await apiCall('auth', 'login', 'POST', { email, password });
            
            if (res.success) {
                setAuth(res.token, res.user);
                showToast('تم تسجيل الدخول بنجاح');
                window.location.href = isAdmin() ? 'admin/dashboard.html' : 'index.html';
            } else {
                showToast(res.message, 'error');
            }
            
            btn.disabled = false;
            btn.textContent = 'تسجيل الدخول';
        });
    }
    
    // Register form
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const data = {
                first_name: document.getElementById('first_name').value,
                last_name: document.getElementById('last_name').value,
                email: document.getElementById('email').value,
                phone: document.getElementById('phone').value,
                address: document.getElementById('address').value,
                password: document.getElementById('password').value
            };
            
            const btn = registerForm.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.textContent = 'جاري التسجيل...';
            
            const res = await apiCall('auth', 'register', 'POST', data);
            
            if (res.success) {
                setAuth(res.token, res.user);
                showToast('تم إنشاء الحساب بنجاح');
                window.location.href = 'index.html';
            } else {
                showToast(res.message, 'error');
            }
            
            btn.disabled = false;
            btn.textContent = 'إنشاء حساب';
        });
    }
});