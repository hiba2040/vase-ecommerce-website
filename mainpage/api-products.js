const API_BASE = "http://localhost/webproject/vase_api";

async function fetchProductsFromDB() {
    const res = await fetch(`${API_BASE}/get_products.php`);
    const data = await res.json().catch(() => ({}));
    return data.products || [];
}
