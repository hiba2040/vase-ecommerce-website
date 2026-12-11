function handleDateFilter(select) {
    const dateBox = document.getElementById('customDateRange');
    const form = document.querySelector('.users-filters');

    if (select.value === 'custom') {
        dateBox.style.display = 'flex';
        form.classList.add('expanded'); // 👈 توسعة الفورم
    } else {
        dateBox.style.display = 'none';
        form.classList.remove('expanded'); // 👈 يرجع طبيعي
    }
}

const minRange = document.getElementById('minRange');
const maxRange = document.getElementById('maxRange');
const track = document.getElementById('rangeTrack');

const minVal = document.getElementById('minVal');
const maxVal = document.getElementById('maxVal');
const minInput = document.getElementById('minInput');
const maxInput = document.getElementById('maxInput');

const ABS_MIN = 0;
const ABS_MAX = parseInt(minRange.max);

function updateRange() {
    let min = Math.max(ABS_MIN, parseInt(minRange.value));
    let max = Math.min(ABS_MAX, parseInt(maxRange.value));

    if (min > max) [min, max] = [max, min];

    minRange.value = min;
    maxRange.value = max;

    minVal.textContent = min;
    maxVal.textContent = max;

    minInput.value = min;
    maxInput.value = max;

    const minP = (min / ABS_MAX) * 100;
    const maxP = (max / ABS_MAX) * 100;

    track.style.background =
        `linear-gradient(to right,
        #ddd ${minP}%,
        #3a8899 ${minP}%,
        #3a8899 ${maxP}%,
        #ddd ${maxP}%)`;
}

minRange.addEventListener('input', updateRange);
maxRange.addEventListener('input', updateRange);
updateRange();
function openViewOrder(orderId) {
    const modal = document.getElementById('viewOrderModal');
    const content = document.getElementById('orderDetailsContent');

    modal.style.display = 'flex';   // مش block
    content.innerHTML = 'Loading...';

    fetch(`../backend/get_order_view.php?id=${orderId}`)
        .then(res => res.text())
        .then(html => content.innerHTML = html);
}

function closeViewOrder() {
    document.getElementById('viewOrderModal').style.display = 'none';
}
function saveOrderStatus() {
    const id = document.getElementById('currentOrderId').value;
    const status = document.getElementById('orderStatus').value;

    fetch('../backend/update_order_status.php', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: `id=${id}&status=${status}`
    })
        .then(res => res.json())
        .then(data => {

            if (data.error === 'out_of_stock') {
                alert(
                    'Cannot complete order.\nOut of stock:\n- ' +
                    data.items.join('\n- ')
                );
                return;
            }
            if (data.error === 'insufficient_stock') {
                alert(
                    'Cannot complete order.\nInsufficient stock:\n- ' +
                    data.items.join('\n- ')
                );
                return;
            }


            if (data.success) {
                location.reload();
            }
        });
}
function deleteOrder(orderId) {
    if (!confirm("Are you sure you want to delete this order?")) return;

    fetch('../backend/delete_order.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `id=${orderId}`
    })
        .then(res => {
            if (!res.ok) throw new Error('Delete failed');
            return res.text();
        })
        .then(() => {
            alert('Order deleted successfully');
            location.reload();
        })
        .catch(err => alert(err.message));
}
