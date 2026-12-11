
/* ===== DB products fetch ===== */

async function fetchProductsFromDB() {
    const res = await fetch(`${window.API_BASE
    }/get_products.php`);
    const data = await res.json().catch(() => ({}));
    return data.products || [];
}
// ===== Safe fallbacks (ما بتستبدل شي موجود) =====
if (typeof loadFavIds !== "function") {
    function loadFavIds() {
        return JSON.parse(localStorage.getItem("favorites_ids") || "[]");
    }
}

if (typeof isFav !== "function") {
    function isFav(id) {
        return loadFavIds().includes(Number(id));
    }
}

if (typeof refreshFavHearts !== "function") {
    function refreshFavHearts(productId) {
        const on = isFav(productId);
        document
            .querySelectorAll(`.product[data-id="${productId}"] .icon-fav i`)
            .forEach(icon => {
                icon.classList.toggle("fa-solid", on);
                icon.classList.toggle("fa-regular", !on);
            });
    }
}

if (typeof syncAllFavIcons !== "function") {
    function syncAllFavIcons() {
        const favs = loadFavIds();
        document.querySelectorAll(".product").forEach(card => {
            const id = Number(card.dataset.id);
            const icon = card.querySelector(".icon-fav i");
            if (!icon) return;
            const on = favs.includes(id);
            icon.classList.toggle("fa-solid", on);
            icon.classList.toggle("fa-regular", !on);
        });
    }
}

/* ========== Favorites (by DB id) ========== */
function loadFavIds() {
    return JSON.parse(localStorage.getItem("favorites_ids") || "[]");
}
function saveFavIds(arr) {
    localStorage.setItem("favorites_ids", JSON.stringify(arr));
}
function isFav(id) {
    return loadFavIds().includes(Number(id));
}
function toggleFav(id) {
    id = Number(id);
    const favs = loadFavIds();
    const idx = favs.indexOf(id);
    if (idx >= 0) favs.splice(idx, 1);
    else favs.push(id);
    saveFavIds(favs);
    return favs.includes(id);
}
function syncAllFavIcons() {
    const favs = loadFavIds();
    document.querySelectorAll(".product[data-id]").forEach(card => {
        const id = Number(card.dataset.id);
        const icon = card.querySelector(".icon-fav i");
        if (!icon) return;
        const on = favs.includes(id);
        icon.classList.toggle("fa-solid", on);
        icon.classList.toggle("fa-regular", !on);
    });
}

/* ========== Cart (by DB id) ========== */
function loadCart() {
    return JSON.parse(localStorage.getItem("cart_items") || "[]"); // [{product_id, qty}]
}
function saveCart(arr) {
    localStorage.setItem("cart_items", JSON.stringify(arr));
}
function addToCartById(productId, qty = 1) {
    productId = Number(productId);
    qty = Number(qty) || 1;
    if (qty < 1) qty = 1;

    const cart = loadCart();
    const found = cart.find(x => x.product_id === productId);
    if (found) found.qty += qty;
    else cart.push({ product_id: productId, qty });
    saveCart(cart);
}
function updateCartBadge() {
    const countEl = document.getElementById("cart-count");
    if (!countEl) return;
    const cart = loadCart();
    const total = cart.reduce((s, it) => s + (Number(it.qty) || 0), 0);
    countEl.textContent = total;
}

/* ===== Toast (اختياري) ===== */
function showCartToast(msg = "Added successfully ✓") {
    let toast = document.getElementById("cart-toast");
    if (!toast) {
        toast = document.createElement("div");
        toast.id = "cart-toast";
        toast.style.position = "fixed";
        toast.style.right = "20px";
        toast.style.bottom = "20px";
        toast.style.padding = "12px 16px";
        toast.style.borderRadius = "12px";
        toast.style.background = "#1fbf75";
        toast.style.color = "#fff";
        toast.style.boxShadow = "0 10px 30px rgba(0,0,0,.2)";
        toast.style.opacity = "0";
        toast.style.transform = "translateY(10px)";
        toast.style.transition = "all .25s ease";
        toast.style.zIndex = "99999";
        document.body.appendChild(toast);
    }
    toast.textContent = msg;
    toast.style.opacity = "1";
    toast.style.transform = "translateY(0)";
    clearTimeout(toast._t);
    toast._t = setTimeout(() => {
        toast.style.opacity = "0";
        toast.style.transform = "translateY(10px)";
    }, 1400);
}

/* ===== Card (DOM) ===== */
function createProductCard(p) {
    const hover = (p.gallery && p.gallery[1]) ? p.gallery[1] : p.main_image;
    const out = Number(p.stock) <= 0;   // ✅ هذا السطر أهم شي

    const card = document.createElement("div");
    card.className = "product";
    card.dataset.id = p.id;

    card.innerHTML = `
    <div class="image-container">
      <img src="${p.main_image}" alt="${p.title}" class="main-img">
      <img src="${hover}" alt="${p.title}" class="hover-img">

      <div class="icons">
        <button class="icon-cart" type="button" ${out ? "disabled" : ""}>
          <i class="fa fa-shopping-cart"></i>
        </button>

        <button class="icon-fav" type="button">
          <i class="${isFav(p.id) ? "fa-solid" : "fa-regular"} fa-heart"></i>
        </button>

        <button class="view-btn" type="button">
          <i class="fa fa-eye"></i>
        </button>
      </div>
    </div>

    <h3>${p.title}</h3>
    <p>$${Number(p.price).toFixed(2)}</p>

    <button class="add-to-cart" type="button" ${out ? "disabled" : ""}>
      ${out ? "Out of Stock" : "Add to Cart"}
    </button>
  `;

    // view
    card.querySelector(".view-btn").addEventListener("click", () => {
        location.href = `product.html?id=${p.id}`;
    });

    // cart (بس لو مش out)
    if (!out) {
        const doAdd = () => {
            addToCartById(p.id, 1);
            updateCartBadge();
            showCartToast();
        };
        card.querySelector(".icon-cart").addEventListener("click", doAdd);
        card.querySelector(".add-to-cart").addEventListener("click", doAdd);
    } else {
        // (اختياري) رسالة لو كبس على الكرت disabled مش لازم
    }

    // fav
    card.querySelector(".icon-fav").addEventListener("click", () => {
        toggleFav(p.id);
        syncAllFavIcons();
    });

    return card;
}


document.addEventListener("DOMContentLoaded", async () => {
    console.log("✅ render.js DOMContentLoaded fired");

    const ourGrid = document.getElementById("our-products-grid");
    const recentGrid = document.getElementById("recent-products");
    const topGrid = document.getElementById("top-sellers");
    const buttons = document.querySelectorAll(".our-btn");

    console.log("grids:", { ourGrid, recentGrid, topGrid, buttonsCount: buttons.length });

    // صفحات غير mainpage ما فيها هدول → بس حدثي badge و fav icons واطلعي
    if (!ourGrid || !recentGrid || !topGrid) {
        if (typeof updateCartBadge === "function") updateCartBadge();
        if (typeof syncAllFavIcons === "function") syncAllFavIcons();
        return;
    }

    let products = [];
    try {
        products = await fetchProductsFromDB();
        console.log("✅ fetched products:", products.length);
    } catch (e) {
        console.error("❌ fetchProductsFromDB failed:", e);
        ourGrid.innerHTML = `<p style="text-align:center;opacity:.7">Failed to load products</p>`;
        return;
    }

    function shuffle(arr) {
        const a = arr.slice();
        for (let i = a.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [a[i], a[j]] = [a[j], a[i]];
        }
        return a;
    }

    function renderOur(filter = "all") {
        ourGrid.innerHTML = "";

        const list =
            filter === "all"
                ? products
                : products.filter(p => String(p.section || "").toLowerCase() === String(filter).toLowerCase());

        const shown = shuffle(list).slice(0, 6);
        console.log("renderOur:", filter, "shown:", shown.length);

        shown.forEach(p => ourGrid.appendChild(createProductCard(p)));

        if (typeof syncAllFavIcons === "function") syncAllFavIcons();
    }

    renderOur("all");

    buttons.forEach(btn => {
        btn.addEventListener("click", () => {
            buttons.forEach(b => b.classList.remove("active"));
            btn.classList.add("active");
            renderOur(btn.dataset.filter);
        });
    });

    // Recent
    recentGrid.innerHTML = "";
    products.slice(-4).reverse().forEach(p => recentGrid.appendChild(createProductCard(p)));

    // Top sellers
    topGrid.innerHTML = "";
    products.forEach(p => {
        if (Number(p.is_top_seller) === 1) topGrid.appendChild(createProductCard(p));
    });

    if (typeof syncAllFavIcons === "function") syncAllFavIcons();
    if (typeof updateCartBadge === "function") updateCartBadge();
});


