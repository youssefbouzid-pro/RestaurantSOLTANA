async function loadDashboard() {
    const container = document.getElementById('dashboard-stats');
    if (!container) return;
    
    const res = await apiCall('stats', 'dashboard');
    if (!res.success) return;
    
    const d = res.data;
    
    container.innerHTML = `
        <div class="stats-grid">
            <div class="stat-card">
                <div class="value">${parseFloat(d.total_sales).toFixed(0)} د.ت</div>
                <div class="label">إجمالي المبيعات</div>
            </div>
            <div class="stat-card">
                <div class="value">${d.total_orders}</div>
                <div class="label">إجمالي الطلبات</div>
            </div>
            <div class="stat-card">
                <div class="value">${d.orders_today}</div>
                <div class="label">طلبات اليوم</div>
            </div>
            <div class="stat-card">
                <div class="value">${parseFloat(d.revenue_today).toFixed(0)} د.ت</div>
                <div class="label">إيرادات اليوم</div>
            </div>
            <div class="stat-card">
                <div class="value">${d.reservations_today}</div>
                <div class="label">حجوزات اليوم</div>
            </div>
        </div>
        
        <div class="admin-card">
            <h3>الأطباق الأكثر طلباً</h3>
            <table>
                <tr><th>الطبق</th><th>الفرنسية</th><th>العدد</th></tr>
                ${d.popular_dishes.map(p => `<tr><td>${p.name_ar}</td><td>${p.name_fr}</td><td>${p.count}</td></tr>`).join('')}
            </table>
        </div>
        
        <div class="admin-card">
            <h3>أحدث الطلبات</h3>
            <table>
                <tr><th>رقم الطلب</th><th>العميل</th><th>المبلغ</th><th>الحالة</th><th>التاريخ</th></tr>
                ${d.recent_orders.map(o => `
                    <tr>
                        <td>${o.order_number}</td>
                        <td>${o.first_name} ${o.last_name}</td>
                        <td>${parseFloat(o.total_amount).toFixed(2)} د.ت</td>
                        <td><span class="badge status-${o.status}">${o.status}</span></td>
                        <td>${new Date(o.order_date).toLocaleDateString('ar-TN')}</td>
                    </tr>
                `).join('')}
            </table>
        </div>
    `;
}

async function loadAdminOrders() {
    const container = document.getElementById('admin-orders');
    if (!container) return;
    
    const res = await apiCall('orders', 'getAll');
    if (!res.success) return;
    
    container.innerHTML = `
        <table>
            <tr><th>رقم الطلب</th><th>العميل</th><th>البريد</th><th>المبلغ</th><th>الحالة</th><th>التاريخ</th><th>إجراء</th></tr>
            ${res.data.map(o => `
                <tr>
                    <td>${o.order_number}</td>
                    <td>${o.first_name || '-'} ${o.last_name || ''}</td>
                    <td>${o.email || '-'}</td>
                    <td>${parseFloat(o.total_amount).toFixed(2)} د.ت</td>
                    <td><span class="badge status-${o.status}">${o.status}</span></td>
                    <td>${new Date(o.order_date).toLocaleDateString('ar-TN')}</td>
                    <td>
                        <select onchange="updateOrderStatus(${o.id}, this.value)" style="padding:5px;">
                            <option value="pending" ${o.status==='pending'?'selected':''}>قيد الانتظار</option>
                            <option value="confirmed" ${o.status==='confirmed'?'selected':''}>مؤكد</option>
                            <option value="preparing" ${o.status==='preparing'?'selected':''}>قيد التحضير</option>
                            <option value="ready" ${o.status==='ready'?'selected':''}>جاهز</option>
                            <option value="delivered" ${o.status==='delivered'?'selected':''}>تم التوصيل</option>
                            <option value="cancelled" ${o.status==='cancelled'?'selected':''}>ملغي</option>
                        </select>
                    </td>
                </tr>
            `).join('')}
        </table>
    `;
}

async function updateOrderStatus(id, status) {
    await apiCall('orders', 'updateStatus', 'PUT', { id, status });
    showToast('تم تحديث الحالة');
}

async function loadAdminReservations() {
    const container = document.getElementById('admin-reservations');
    if (!container) return;
    
    const res = await apiCall('reservations', 'getAll');
    if (!res.success) return;
    
    container.innerHTML = `
        <table>
            <tr><th>رقم الحجز</th><th>العميل</th><th>الهاتف</th><th>التاريخ</th><th>الوقت</th><th>العدد</th><th>الحالة</th><th>إجراء</th></tr>
            ${res.data.map(r => `
                <tr>
                    <td>${r.reservation_number}</td>
                    <td>${r.guest_name}</td>
                    <td>${r.guest_phone}</td>
                    <td>${r.reservation_date}</td>
                    <td>${r.reservation_time}</td>
                    <td>${r.number_of_guests}</td>
                    <td><span class="badge status-${r.status}">${r.status}</span></td>
                    <td>
                        <select onchange="updateReservationStatus(${r.id}, this.value)" style="padding:5px;">
                            <option value="pending" ${r.status==='pending'?'selected':''}>قيد الانتظار</option>
                            <option value="confirmed" ${r.status==='confirmed'?'selected':''}>مؤكد</option>
                            <option value="cancelled" ${r.status==='cancelled'?'selected':''}>ملغي</option>
                            <option value="completed" ${r.status==='completed'?'selected':''}>مكتمل</option>
                        </select>
                    </td>
                </tr>
            `).join('')}
        </table>
    `;
}

async function updateReservationStatus(id, status) {
    await apiCall('reservations', 'updateStatus', 'PUT', { id, status });
    showToast('تم تحديث الحالة');
}

async function loadAdminDishes() {
    const container = document.getElementById('admin-dishes');
    if (!container) return;
    
    const res = await apiCall('dishes', 'getAll');
    if (!res.success) return;
    
    container.innerHTML = `
        <table>
            <tr><th>الاسم</th><th>الفرنسية</th><th>السعر</th><th>الشعبية</th><th>حالة</th><th>إجراء</th></tr>
            ${res.data.map(d => `
                <tr>
                    <td>${d.name_ar}</td>
                    <td>${d.name_fr}</td>
                    <td>${parseFloat(d.price).toFixed(2)} د.ت</td>
                    <td>${d.is_popular ? '⭐' : '-'}</td>
                    <td><span class="badge status-${d.is_available ? 'confirmed' : 'cancelled'}">${d.is_available ? 'متاح' : 'غير متاح'}</span></td>
                    <td><button class="btn btn-primary" onclick="deleteDish(${d.id})" style="padding:5px 12px;">حذف</button></td>
                </tr>
            `).join('')}
        </table>
    `;
}

async function deleteDish(id) {
    if (!confirm('هل أنت متأكد؟')) return;
    const res = await apiCall('dishes', 'delete', 'DELETE');
    if (res.success) {
        showToast('تم الحذف');
        loadAdminDishes();
    }
}

async function addDish() {
    const name_ar = prompt('اسم الطبق (عربي):');
    const name_fr = prompt('اسم الطبق (فرنسي):');
    const price = prompt('السعر:');
    const category_id = prompt('رقم التصنيف (1-4):');
    
    if (!name_ar || !name_fr || !price) return;
    
    const res = await apiCall('dishes', 'create', 'POST', {
        name_ar, name_fr, price, category_id,
        description_ar: '', description_fr: '',
        is_popular: 0, preparation_time: 30
    });
    
    if (res.success) {
        showToast('تمت الإضافة');
        loadAdminDishes();
    }
}

document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('dashboard-stats')) loadDashboard();
    if (document.getElementById('admin-orders')) loadAdminOrders();
    if (document.getElementById('admin-reservations')) loadAdminReservations();
    if (document.getElementById('admin-dishes')) loadAdminDishes();
});