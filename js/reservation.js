document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('reservationForm');
    if (!form) return;
    
    // Set min date to today
    const dateInput = document.getElementById('reservation_date');
    if (dateInput) {
        dateInput.min = new Date().toISOString().split('T')[0];
    }
    
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        if (!isLoggedIn()) {
            showToast('يجب تسجيل الدخول أولاً', 'error');
            setTimeout(() => window.location.href = 'login.html', 1500);
            return;
        }
        
        const data = {
            guest_name: document.getElementById('guest_name').value,
            guest_email: document.getElementById('guest_email').value,
            guest_phone: document.getElementById('guest_phone').value,
            reservation_date: document.getElementById('reservation_date').value,
            reservation_time: document.getElementById('reservation_time').value,
            number_of_guests: document.getElementById('number_of_guests').value,
            table_preference: document.getElementById('table_preference').value,
            special_requests: document.getElementById('special_requests').value
        };
        
        const btn = form.querySelector('button[type="submit"]');
        btn.disabled = true;
        btn.textContent = 'جاري الحجز...';
        
        const res = await apiCall('reservations', 'create', 'POST', data);
        
        if (res.success) {
            showToast('تم الحجز بنجاح! رقم الحجز: ' + res.reservation_number);
            setTimeout(() => window.location.href = 'profile.html', 2000);
        } else {
            showToast(res.message, 'error');
        }
        
        btn.disabled = false;
        btn.textContent = 'حجز الطاولة';
    });
});