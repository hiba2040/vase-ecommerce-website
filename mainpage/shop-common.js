/* =======================
   SHOP COMMON (DB ID)
======================= */
// تعريف عالمي مرة وحدة
window.API_BASE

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
    return favs.includes(id); // ✅ ترجع true/false
}
function syncFavForId(id) {
    const on = isFav(id);
    document.querySelectorAll(`.product[data-id="${id}"] .icon-fav i`).forEach(icon => {
        icon.classList.toggle("fa-solid", on);
        icon.classList.toggle("fa-regular", !on);
    });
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

/* ===== Cart ===== */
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
    const found = cart.find(x => Number(x.product_id) === productId);
    if (found) found.qty += qty;
    else cart.push({ product_id: productId, qty });

    saveCart(cart);
}
function updateCartBadge() {
    const countEl = document.getElementById("cart-count");
    if (!countEl) return;
    const cart = loadCart();
    const total = cart.reduce((sum, it) => sum + (Number(it.qty) || 0), 0);
    countEl.textContent = total;
}

/* ===== Toast (green box) ===== */
function showCartToast(msg = "Added successfully ✓") {
    let toast = document.getElementById("cart-toast");
    if (!toast) {
        toast = document.createElement("div");
        toast.id = "cart-toast";
        toast.style.position = "fixed";
        toast.style.left = "50%";
        toast.style.bottom = "30px";
        toast.style.transform = "translateX(-50%)";
        toast.style.padding = "12px 18px";
        toast.style.borderRadius = "12px";
        toast.style.background = "#2ecc71";
        toast.style.color = "#fff";
        toast.style.fontWeight = "600";
        toast.style.boxShadow = "0 10px 25px rgba(0,0,0,.2)";
        toast.style.opacity = "0";
        toast.style.transition = "opacity .25s ease";
        toast.style.zIndex = "99999";
        document.body.appendChild(toast);
    }
    toast.textContent = msg;
    toast.style.opacity = "1";
    clearTimeout(window.__toastTimer);
    window.__toastTimer = setTimeout(() => (toast.style.opacity = "0"), 1400);
}

/* ===== Card builder (DB product object) ===== */
function createProductCardDB(p) {
    const card = document.createElement("div");
    card.className = "product";
    card.dataset.id = p.id;

    const out = Number(p.stock) <= 0;
    const hover = (p.gallery && p.gallery[1]) ? p.gallery[1] : p.main_image;

    card.innerHTML = `
      <div class="image-container">
        <img src="${p.main_image}" alt="${p.title}" class="main-img">
        <img src="${hover}" alt="${p.title}" class="hover-img">

        <div class="icons">
          <button class="icon-cart" type="button" title="Add to cart" ${out ? "disabled" : ""}>
            <i class="fa fa-shopping-cart"></i>
          </button>

          <button class="icon-fav" type="button" title="Favorite">
            <i class="${isFav(p.id) ? "fa-solid" : "fa-regular"} fa-heart"></i>
          </button>

          <button class="view-btn" type="button" title="View">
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

    /* ========= VIEW ========= */
    card.querySelector(".view-btn").addEventListener("click", (e) => {
        e.stopPropagation();
        location.href = `product.html?id=${p.id}`;
    });

    /* ========= FAVORITE ========= */
    card.querySelector(".icon-fav").addEventListener("click", (e) => {
        e.stopPropagation();
        toggleFav(p.id);
        syncFavForId(p.id);
        saveStateToServer?.();
    });

    /* ========= ADD TO CART ========= */
    if (!out) {
        const doAdd = (e) => {
            e?.stopPropagation();
            addToCartById(p.id, 1);
            updateCartBadge();
            showCartToast("Added successfully ✓");
            saveStateToServer?.();
        };

        card.querySelector(".icon-cart").addEventListener("click", doAdd);
        card.querySelector(".add-to-cart").addEventListener("click", doAdd);
    }

    return card;
}


function buildLocalState() {
    return {
        favorites_ids: JSON.parse(localStorage.getItem("favorites_ids") || "[]"),
        cart_items: JSON.parse(localStorage.getItem("cart_items") || "[]"),
        // أي شي ثاني بدك تحفظيه:
        // theme: localStorage.getItem("theme") || "light",
        // language: localStorage.getItem("lang") || "en",
    };
}

function applyStateToLocal(state) {
    if (state.favorites_ids) localStorage.setItem("favorites_ids", JSON.stringify(state.favorites_ids));
    if (state.cart_items) localStorage.setItem("cart_items", JSON.stringify(state.cart_items));
}

async function mergeStateAfterLogin() {
    const localState = buildLocalState();

    const res = await fetch(`${window.API_BASE
    }/merge_state.php`, {
        method: "POST",
        headers: {"Content-Type":"application/json"},
        credentials: "include",
        body: JSON.stringify({ state: localState })
    });

    const data = await res.json();
    if (data.ok && data.state) {
        applyStateToLocal(data.state);
        if (typeof syncAllFavIcons === "function") syncAllFavIcons();
        if (typeof updateCartBadge === "function") updateCartBadge();
    }
}


// ====== DB state sync (shop-common.js) ======
window.API_BASE = window.API_BASE || "http://localhost/webproject/vase_api";
window.API      = window.API      || window.API_BASE;

async function loadStateFromServer() {
    const res = await fetch(`${window.API}/get_state.php`, { credentials:"include" });
    const data = await res.json().catch(()=>({}));
    if (!res.ok) return;

    // data.state = { favorites_ids:[], cart_items:[] }
    const st = data.state || {};
    localStorage.setItem("favorites_ids", JSON.stringify(st.favorites_ids || []));
    localStorage.setItem("cart_items", JSON.stringify(st.cart_items || []));

    if (typeof updateCartBadge === "function") updateCartBadge();
    if (typeof syncAllFavIcons === "function") syncAllFavIcons();
}

async function saveStateToServer() {
    const favorites_ids = JSON.parse(localStorage.getItem("favorites_ids") || "[]");
    const cart_items    = JSON.parse(localStorage.getItem("cart_items") || "[]");

    await fetch(`${window.API}/save_state.php`, {
        method: "POST",
        headers: {"Content-Type":"application/json"},
        credentials:"include",
        body: JSON.stringify({ favorites_ids, cart_items })
    }).catch(()=>{});
}
