function postJson(payload, cb) {
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'ajax/food.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() { cb(this.responseText.trim()); };
    xhr.send(payload);
}
function postForm(data, cb) {
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'ajax/food.php', true);
    xhr.onload = function() { cb(this.responseText.trim()); };
    xhr.send(data);
}

// ====== FOOD ITEMS ======
function get_food() {
    postJson('get_food=1', function(html) {
        document.getElementById('food-data').innerHTML = html;
    });
}

const foodForm = document.getElementById('food-form');
foodForm.addEventListener('submit', function(e) {
    e.preventDefault();
    const data = new FormData(foodForm);
    const isEdit = foodForm.elements['item_id'].value;
    data.append(isEdit ? 'update_food' : 'add_food', '');
    postForm(data, function(res) {
        if(res == 1) {
            alert('success', isEdit ? 'Đã cập nhật món ăn!' : 'Đã thêm món ăn!');
            foodForm.reset();
            foodForm.elements['item_id'].value = '';
            document.getElementById('food-img-preview').src = '';
            document.getElementById('food-img-preview').style.display = 'none';
            get_food();
        } else {
            alert('error', 'Không thể lưu. Kiểm tra lại tên và giá!');
        }
    });
});

function edit_food(id) {
    postJson('get_food_item=1&item_id='+id, function(res) {
        const d = JSON.parse(res);
        foodForm.elements['item_id'].value = d.id;
        foodForm.elements['name'].value = d.name;
        foodForm.elements['price'].value = d.price;
        foodForm.elements['category'].value = d.category || '';
        foodForm.elements['description'].value = d.description || '';
        if(d.image) {
            const prev = document.getElementById('food-img-preview');
            prev.src = '../images/rooms/' + d.image;
            prev.style.display = 'block';
        }
        foodForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
}

function toggle_food(id, val) {
    postJson('toggle_food='+id+'&value='+val, function(res) {
        if(res == 1) get_food();
        else alert('error', 'Không thể đổi trạng thái!');
    });
}

function delete_food(id) {
    if(!confirm('Xóa món ăn này?')) return;
    postJson('delete_food=1&item_id='+id, function(res) {
        if(res == 1) { alert('success', 'Đã xóa!'); get_food(); }
        else alert('error', 'Không thể xóa!');
    });
}

// ====== FOOD ORDERS ======
function get_food_orders(search='') {
    postJson('get_food_orders=1&search='+encodeURIComponent(search), function(html) {
        document.getElementById('orders-data').innerHTML = html;
    });
}

function update_order_status(id, status) {
    postJson('update_order_status=1&order_id='+id+'&status='+encodeURIComponent(status), function(res) {
        if(res == 1) { alert('success', 'Đã cập nhật!'); get_food_orders(document.getElementById('order-search').value); }
        else alert('error', 'Cập nhật thất bại!');
    });
}

document.getElementById('food-img-input').addEventListener('change', function() {
    const file = this.files[0];
    if(file) {
        const prev = document.getElementById('food-img-preview');
        prev.src = URL.createObjectURL(file);
        prev.style.display = 'block';
    }
});

window.onload = function() { get_food(); get_food_orders(); };
