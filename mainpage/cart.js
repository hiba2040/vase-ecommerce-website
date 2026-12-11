// cart.js
document.addEventListener("DOMContentLoaded", async () => {
    const itemsContainer = document.getElementById("cart-items");
    const subtotalEl = document.getElementById("cart-subtotal");
    const totalEl = document.getElementById("cart-total");

    if (!itemsContainer || !subtotalEl || !totalEl) return;


    if (typeof loadCart !== "function" || typeof saveCart !== "function") {
        console.error("loadCart/saveCart not found. Make sure shop-common.js is loaded before cart.js");
        return;
    }


    if (typeof fetchProductsFromDB !== "function") {
        console.error("fetchProductsFromDB not found. Make sure api-products.js (or render.js) is loaded before cart.js");
        return;
    }

    let products = [];
    try {
        products = await fetchProductsFromDB(); // [{id,title,price,main_image,...}]
    } catch (e) {
        console.error("Failed to fetch products:", e);
    }

    const byId = new Map(products.map(p => [Number(p.id), p]));

    function renderCart() {
        const cart = loadCart(); // [{product_id, qty}]

        if (!cart.length) {
            itemsContainer.innerHTML = `<div class="cart-empty-box">Your cart is currently empty 💙</div>`;
            subtotalEl.textContent = "0 ₪";
            totalEl.textContent = "0 ₪";
            if (typeof updateCartBadge === "function") updateCartBadge();
            return;
        }

        itemsContainer.innerHTML = "";
        let subtotal = 0;

        cart.forEach(item => {
            const pid = Number(item.product_id);
            const qty = Number(item.qty) || 1;

            const product = byId.get(pid);
            if (!product) return;

            const price = Number(product.price) || 0;
            const lineTotal = price * qty;
            subtotal += lineTotal;

            const row = document.createElement("div");
            row.className = "cart-row";
            row.dataset.id = pid;

            row.innerHTML = `
        <div class="cart-product">
          <img src="${product.main_image}" alt="${product.title}">
          <div class="cart-product-info">
            <h3>${product.title}</h3>
            <p class="price">${price} ₪</p>
          </div>
        </div>

        <div class="cart-qty">
          <div class="qty-controls">
            <button class="qty-btn" type="button" data-change="-1">-</button>
            <span class="qty-value">${qty}</span>
            <button class="qty-btn" type="button" data-change="1">+</button>
          </div>
          <span class="remove-link" style="cursor:pointer;">Remove item</span>
        </div>

        <div class="cart-line-total">${lineTotal} ₪</div>
      `;

            const minusBtn = row.querySelector('.qty-btn[data-change="-1"]');
            const plusBtn = row.querySelector('.qty-btn[data-change="1"]');
            const removeLink = row.querySelector(".remove-link");

            minusBtn.addEventListener("click", () => {
                const newCart = loadCart().map(x => {
                    if (Number(x.product_id) !== pid) return x;
                    return { ...x, qty: Math.max(1, (Number(x.qty) || 1) - 1) };
                });
                saveCart(newCart);
                if (typeof updateCartBadge === "function") updateCartBadge();
                renderCart();
            });

            plusBtn.addEventListener("click", () => {
                const newCart = loadCart().map(x => {
                    if (Number(x.product_id) !== pid) return x;
                    return { ...x, qty: (Number(x.qty) || 1) + 1 };
                });
                saveCart(newCart);
                if (typeof updateCartBadge === "function") updateCartBadge();
                renderCart();
            });

            removeLink.addEventListener("click", () => {
                const newCart = loadCart().filter(x => Number(x.product_id) !== pid);
                saveCart(newCart);
                if (typeof updateCartBadge === "function") updateCartBadge();
                renderCart();
            });

            itemsContainer.appendChild(row);
        });

        subtotalEl.textContent = `${subtotal} ₪`;
        totalEl.textContent = `${subtotal} ₪`;
        if (typeof updateCartBadge === "function") updateCartBadge();
    }

    renderCart();
});
