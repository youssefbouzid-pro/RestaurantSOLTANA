let cart = JSON.parse(localStorage.getItem('cart') || '[]');

function saveCart() {
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCount();
    renderCart();
}

function addToCart(item) {
    const existing = cart.find(i => i.id === item.id && i.type === item.type);
    if (existing) {
        existing.quantity++;
    } else {
        cart.push({ ...item, quantity: 1 });
    }
    saveCart();
    showToast('تمت الإضافة إلى السلة');
}

function removeFromCart(index) {
    cart.splice(index, 1);
    saveCart();
}

function updateQuantity(index, qty) {
    if (qty <= 0) {
        removeFromCart(index);
    } else {
        cart[index].quantity = qty;
        saveCart();
    }
}

function getTotal() {
    return cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
}

function renderCart() {
    const container = document.getElementById('cart-items');
    if (!container) return;
    
    if (cart.length === 0) {
        container.innerHTML = '<div class="empty-state"><div class="icon"></div><h3>السلة فارغة</h3><p>أضف بعض الأطباق اللذيذة!</p></div>';
        return;
    }
    
    container.innerHTML = cart.map((item, i) => `
        <div class="cart-item">
            <div>
                <h4>${item.name}</h4>
                <small>${item.type === 'pack' ? 'باك يومي' : 'طبق'}</small>
            </div>
            <div style="display:flex;align-items:center;gap:15px;">
                <div style="display:flex;align-items:center;gap:10px;">
                    <button class="btn btn-secondary" onclick="updateQuantity(${i},${item.quantity-1})" style="padding:5px 12px;">-</button>
                    <span>${item.quantity}</span>
                    <button class="btn btn-secondary" onclick="updateQuantity(${i},${item.quantity+1})" style="padding:5px 12px;">+</button>
                </div>
                <strong>${(item.price * item.quantity).toFixed(2)} د.ت</strong>
                <button class="btn btn-primary" onclick="removeFromCart(${i})" style="padding:5px 12px;background:#9e9e9e;">✕</button>
            </div>
        </div>
    `).join('');
    
    const totalEl = document.getElementById('cart-total');
    if (totalEl) totalEl.textContent = getTotal().toFixed(2) + ' د.ت';
}

async function placeOrder() {
    if (cart.length === 0) { showToast('السلة فارغة', 'error'); return; }
    if (!isLoggedIn()) { window.location.href = 'login.html'; return; }
    
    const address = document.getElementById('delivery-address')?.value || '';
    const notes = document.getElementById('order-notes')?.value || '';
    const payment = document.getElementById('payment-method')?.value || 'cash';
    
    const items = cart.map(item => ({
        dish_id: item.type === 'dish' ? item.id : null,
        pack_id: item.type === 'pack' ? item.id : null,
        item_type: item.type,
        name: item.name,
        quantity: item.quantity,
        unit_price: item.price
    }));
    
    const res = await apiCall('orders', 'create', 'POST', {
        items,
        delivery_address: address,
        notes,
        payment_method: payment,
        delivery_fee: 5
    });
    
    if (res.success) {
        cart = [];
        saveCart();
        showToast('تم إرسال الطلب بنجاح! رقم الطلب: ' + res.order_number);
        setTimeout(() => window.location.href = 'orders.html', 2000);
    } else {
        showToast(res.message, 'error');
    }
}

document.addEventListener('DOMContentLoaded', () => {
    renderCart();
});