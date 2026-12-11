// checkout.js
document.addEventListener("DOMContentLoaded", async () => {
    if (typeof updateCartBadge === "function") updateCartBadge();

    const tbody = document.getElementById("order-items");
    const form  = document.getElementById("checkout-form");
    if (!tbody || !form) return;

    const cityInput   = document.getElementById("city-input");
    const cityDisplay = document.getElementById("order-city");


    const cart = (typeof loadCart === "function") ? loadCart() : [];
    tbody.innerHTML = "";


    if (!cart.length) {
        document.getElementById("order-subtotal").textContent = "0 ₪";
        document.getElementById("order-total").textContent = "0 ₪";
        return;
    }


    let products = [];
    try {
        products = await fetchProductsFromDB();
    } catch (e) {
        console.error("fetchProductsFromDB failed", e);
        return;
    }

    const byId = new Map(products.map(p => [Number(p.id), p]));

    // 3) ابنِ الجدول + احسب subtotal
    let subtotal = 0;

    cart.forEach(item => {
        const pid = Number(item.product_id ?? item.id);
        const qty = Number(item.qty || 1);

        const p = byId.get(pid);
        if (!p) return;

        const price = Number(p.price || 0);
        const lineTotal = price * qty;
        subtotal += lineTotal;

        const tr = document.createElement("tr");
        tr.innerHTML = `<td>${p.title} × ${qty}</td><td>${lineTotal.toFixed(2)} ₪</td>`;
        tbody.appendChild(tr);
    });

    document.getElementById("order-subtotal").textContent = `${subtotal.toFixed(2)} ₪`;
    document.getElementById("order-total").textContent    = `${subtotal.toFixed(2)} ₪`;

    if (cityInput && cityDisplay) {
        cityInput.addEventListener("input", () => {
            cityDisplay.textContent = cityInput.value || "—";
        });
    }

    // 4) Place Order -> ابعث للـ PHP
    form.addEventListener("submit", async (e) => {
        e.preventDefault();

        const cartNow = (typeof loadCart === "function") ? loadCart() : [];
        if (!cartNow.length) return alert("Cart is empty");

        const payload = {
            first_name: form.querySelectorAll('input[type="text"]')[0]?.value.trim() || "",
            last_name:  form.querySelectorAll('input[type="text"]')[1]?.value.trim() || "",
            country:    form.querySelector('input[value]')?.value.trim() || "Palestine",
            city:       document.getElementById("city-input")?.value.trim() || "",
            address:    form.querySelector("textarea")?.value.trim() || "",
            phone:      form.querySelector('input[type="tel"]')?.value.trim() || "",
            payment_method: "cash",
            items: cartNow.map(it => ({
                product_id: Number(it.product_id ?? it.id),
                quantity: Number(it.qty || 1)
            }))
        };

        const res = await fetch(`${window.API_BASE}/create_order.php`, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            credentials: "include",
            body: JSON.stringify(payload)
        });

        const data = await res.json().catch(() => ({}));
        if (!res.ok || !data.ok) return alert(data.message || "Failed to place order");


        if (typeof saveCart === "function") saveCart([]);
        if (typeof updateCartBadge === "function") updateCartBadge();

        alert("Order placed ✅");
        window.location.href = "mainpage.html";
    });
});
