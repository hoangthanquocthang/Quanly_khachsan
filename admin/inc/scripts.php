<script src="scripts/ui.js?v=20260510"></script>
<script src="../js/realtime.js"></script>

<script>
function alert(type, msg, position = 'body') {
    let bs_class = (type == 'success') ? 'alert-success' : 'alert-danger';
    let element = document.createElement('div');
    element.innerHTML = `
        <div class="alert ${bs_class}" role="alert" style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
            <strong>${msg}</strong>
            <button type="button" onclick="this.closest('.custom-alert').remove()" style="background:none;border:none;cursor:pointer;font-size:18px;line-height:1;opacity:.5;padding:0;">&times;</button>
        </div>
        `;

    if (position == 'body') {
        document.body.append(element);
        element.classList.add('custom-alert');
    } else {
        document.getElementById(position).appendChild(element);
    }

    // Xóa cả wrapper element sau 2 giây, không chỉ .alert bên trong
    setTimeout(function() {
        if (element && element.parentNode) {
            element.parentNode.removeChild(element);
        }
    }, 2000);
}

function remAlert() {
    let el = document.querySelector('.custom-alert');
    if (el) el.remove();
}

function setActive() {
    let navbar = document.getElementById('dashboard-menu');
    if (!navbar) return;
    let a_tags = navbar.getElementsByTagName('a');

    for (i = 0; i < a_tags.length; i++) {
        let file = a_tags[i].href.split('/').pop();
        let file_name = file.split('.')[0];

        if (document.location.href.indexOf(file_name) >= 0) {
            a_tags[i].classList.add('active');
        }
    }
}
setActive();
</script>