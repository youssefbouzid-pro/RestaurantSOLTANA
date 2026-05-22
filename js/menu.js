let dishes = [];
let categories = [];

async function loadMenu() {
    const res = await apiCall('dishes', 'getAll');
    if (res.success) {
        dishes = res.data;
        renderDishes(dishes);
    }
    
    const catRes = await apiCall('dishes', 'getCategories');
    if (catRes.success) {
        categories = catRes.data;
        renderCategories();
    }
}

function renderCategories() {
    const container = document.getElementById('category-filters');
    if (!container) return;
    
    let html = '<button class="btn btn-primary" onclick="filterDishes(0)" style="margin:5px;">الكل</button>';
    categories.forEach(cat => {
        html += `<button class="btn btn-secondary" onclick="filterDishes(${cat.id})" style="margin:5px;">${cat.name_ar}</button>`;
    });
    container.innerHTML = html;
}

function filterDishes(categoryId) {
    const filtered = categoryId === 0 ? dishes : dishes.filter(d => d.category_id === categoryId);
    renderDishes(filtered);
}

function renderDishes(items) {
    const container = document.getElementById('dishes-grid');
    if (!container) return;
    
    if (items.length === 0) {
        container.innerHTML = '<div class="empty-state"><h3>لا توجد أطباق</h3></div>';
        return;
    }
    
    container.innerHTML = items.map(d => `
        <div class="card">
            <div class="card-img">🍽️</div>
            <div class="card-body">
                <h3 class="card-title">${d.name_ar}</h3>
                <p class="card-subtitle">${d.name_fr}</p>
                <p style="color:#666;font-size:0.9rem;">${d.description_fr || d.description_ar || ''}</p>
                ${d.is_popular ? '<span class="badge">⭐ مميز</span>' : ''}
                <p class="card-price">${parseFloat(d.price).toFixed(2)} د.ت</p>
                <button class="btn btn-primary" onclick='addToCart({id:${d.id},type:"dish",name:"${d.name_ar}",price:${d.price}})' style="width:100%;">
                    أضف للسلة
                </button>
            </div>
        </div>
    `).join('');
}

document.addEventListener('DOMContentLoaded', loadMenu);