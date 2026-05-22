const API_URL = 'backend/api.php';

function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.style.background = type === 'error' ? '#C1121F' : '#780000';
    toast.textContent = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}

function getToken() { return localStorage.getItem('token'); }
function getUser() { return JSON.parse(localStorage.getItem('user') || '{}'); }
function isLoggedIn() { return !!getToken(); }
function isAdmin() { return getUser().role === 'admin'; }

function setAuth(token, user) {
    localStorage.setItem('token', token);
    localStorage.setItem('user', JSON.stringify(user));
}

function logout() {
    localStorage.removeItem('token');
    localStorage.removeItem('user');
    window.location.href = 'login.html';
}

// FIXED API CALL FUNCTION
async function apiCall(endpoint, action, method = 'GET', data = null) {
    const url = `${API_URL}?endpoint=${endpoint}&action=${action}`;
    console.log('API Request:', method, url, data); // Debugging log
    
    const options = {
        method,
        headers: { 'Content-Type': 'application/json' }
    };
    
    const token = getToken();
    if (token) options.headers['Authorization'] = `Bearer ${token}`;
    
    if (data && method !== 'GET') {
        options.body = JSON.stringify(data);
    }

    try {
        const res = await fetch(url, options);
        console.log('API Response Status:', res.status);

        if (!res.ok) {
            const text = await res.text();
            console.error('Server Error Response:', text);
            return { success: false, message: 'Server Error' };
        }

        return await res.json();
    } catch (error) {
        console.error('Fetch Error:', error);
        return { success: false, message: 'Network Error' };
    }
}

// Update cart count
function updateCartCount() {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    const count = cart.reduce((sum, item) => sum + item.quantity, 0);
    const badge = document.getElementById('cart-count');
    if (badge) {
        badge.textContent = count;
        badge.style.display = count > 0 ? 'inline' : 'none';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    updateCartCount();
    const path = window.location.pathname.split('/').pop();
    document.querySelectorAll('.nav-links a').forEach(a => {
        if (a.getAttribute('href') === path) a.classList.add('active');
    });

    const protectedPages = ['cart.html', 'profile.html', 'orders.html', 'reservation.html'];
    if (protectedPages.includes(path) && !isLoggedIn()) {
        window.location.href = 'login.html';
    }

    const adminPages = ['dashboard.html', 'dishes.html', 'admin-orders.html', 'admin-reservations.html'];
    if (adminPages.includes(path) && (!isLoggedIn() || !isAdmin())) {
        window.location.href = 'login.html';
    }
});