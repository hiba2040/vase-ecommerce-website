window.API_BASE

async function fetchProductsFromDB() {
    const res = await fetch(`${window.API_BASE
    }/get_products.php`);
    const data = await res.json();
    return data.products || [];
}

document.addEventListener("DOMContentLoaded", async () => {
    const grid = document.getElementById("shop-products-grid");
    const titleEl = document.getElementById("shop-title");
    if (!grid) return;

    // لازم تكون موجودة من render.js
    if (typeof createProductCard !== "function") {
        console.error("createProductCard is not defined. Load render.js BEFORE shop.js");
        return;
    }

    // cat from URL
    const params = new URLSearchParams(window.location.search);
    const catRaw = params.get("cat");
    const cat = (catRaw || "").toLowerCase();

    const niceNames = {
        couches: "Couches",
        bedding: "Bedding",
        bath: "Bath",
        kitchen: "Kitchen",
        decor: "Decor Art",
        table: "Table",
    };

    if (titleEl) {
        titleEl.textContent = (cat && niceNames[cat]) ? niceNames[cat] : "All Products";
    }

    // load products once
    const products = await fetchProductsFromDB();

    // baseList by category (section)
    let baseList = products.slice();
    if (cat) {
        baseList = baseList.filter(p => String(p.section || "").toLowerCase() === cat);
    }

    // ========= render helper =========
    function renderList(list) {
        grid.innerHTML = "";
        if (!list.length) {
            grid.innerHTML = `<p style="opacity:.7;text-align:center;width:100%">No products found.</p>`;
            if (typeof updateCartBadge === "function") updateCartBadge();
            return;
        }

        list.forEach(p => grid.appendChild(createProductCard(p)));

        // بعد ما نرسم الكروت: نزامن القلوب + عداد السلة
        if (typeof syncAllFavIcons === "function") syncAllFavIcons();
        if (typeof updateCartBadge === "function") updateCartBadge();
    }

    // ========= toolbar elements =========
    const minRange   = document.getElementById("minRange");
    const maxRange   = document.getElementById("maxRange");
    const minVal     = document.getElementById("minVal");
    const maxVal     = document.getElementById("maxVal");
    const applyPrice = document.getElementById("applyPrice");
    const activeBox  = document.getElementById("activeFilters");
    const sortSelect = document.getElementById("sort-select");
    const rangeFill  = document.getElementById("rangeFill");

    // لو التولبار مش موجود → اعرض المنتجات وخلاص
    if (!minRange || !maxRange || !minVal || !maxVal || !applyPrice || !activeBox) {
        renderList(baseList);
        return;
    }

    // state
    let priceFilter = null; // {min,max}

    // detect min/max from baseList
    const prices = baseList.map(p => Number(p.price)).filter(n => !isNaN(n));
    const minP = prices.length ? Math.min(...prices) : 0;
    const maxP = prices.length ? Math.max(...prices) : 100;

    // init ranges
    minRange.min = minP; minRange.max = maxP; minRange.value = minP;
    maxRange.min = minP; maxRange.max = maxP; maxRange.value = maxP;
    minVal.textContent = minP;
    maxVal.textContent = maxP;

    function normalizeRanges() {
        let a = Number(minRange.value);
        let b = Number(maxRange.value);
        if (a > b) [a, b] = [b, a];
        minVal.textContent = a;
        maxVal.textContent = b;
        return { min: a, max: b };
    }

    function updateRangeUI() {
        let min = +minRange.value;
        let max = +maxRange.value;
        if (min > max) [min, max] = [max, min];

        minVal.textContent = min;
        maxVal.textContent = max;

        if (rangeFill) {
            const denom = (minRange.max - minRange.min) || 1;
            const minPercent = (min - minRange.min) / denom * 100;
            const maxPercent = (max - minRange.min) / denom * 100;
            rangeFill.style.left = minPercent + "%";
            rangeFill.style.width = (maxPercent - minPercent) + "%";
        }
    }

    function sortList(list) {
        const v = sortSelect ? sortSelect.value : "default";
        const arr = list.slice();

        if (v === "price-asc")  arr.sort((a,b)=>Number(a.price)-Number(b.price));
        if (v === "price-desc") arr.sort((a,b)=>Number(b.price)-Number(a.price));
        if (v === "title-asc")  arr.sort((a,b)=>String(a.title).localeCompare(String(b.title)));
        if (v === "title-desc") arr.sort((a,b)=>String(b.title).localeCompare(String(a.title)));

        return arr;
    }

    function renderChips() {
        activeBox.innerHTML = "";
        if (!priceFilter) return;

        const clearBtn = document.createElement("button");
        clearBtn.className = "clear-filters";
        clearBtn.textContent = "Clear Filters";
        clearBtn.addEventListener("click", () => {
            priceFilter = null;
            minRange.value = minP;
            maxRange.value = maxP;
            normalizeRanges();
            updateRangeUI();
            applyAll();
        });

        const chip = document.createElement("div");
        chip.className = "filter-chip";
        chip.innerHTML = `
      <span>Price:</span>
      <span>Range: ${priceFilter.min} ₪ — ${priceFilter.max} ₪</span>
      <span class="chip-x">×</span>
    `;
        chip.querySelector(".chip-x").addEventListener("click", () => {
            priceFilter = null;
            minRange.value = minP;
            maxRange.value = maxP;
            normalizeRanges();
            updateRangeUI();
            applyAll();
        });

        activeBox.appendChild(clearBtn);
        activeBox.appendChild(chip);
    }

    function applyAll() {
        let list = baseList.slice();

        if (priceFilter) {
            list = list.filter(p => {
                const pr = Number(p.price);
                return pr >= priceFilter.min && pr <= priceFilter.max;
            });
        }

        list = sortList(list);
        renderList(list);
        renderChips();
    }

    // events (sliders)
    minRange.addEventListener("input", () => { normalizeRanges(); updateRangeUI(); });
    maxRange.addEventListener("input", () => { normalizeRanges(); updateRangeUI(); });

    // apply filter
    applyPrice.addEventListener("click", () => {
        priceFilter = normalizeRanges();
        updateRangeUI();
        applyAll();
    });

    // sort change
    if (sortSelect) sortSelect.addEventListener("change", applyAll);

    // first render
    normalizeRanges();
    updateRangeUI();
    applyAll();

    // ===== View toggle (Grid / List) =====
    const gridViewBtn = document.getElementById("gridViewBtn");
    const listViewBtn = document.getElementById("listViewBtn");

    if (gridViewBtn && listViewBtn) {
        gridViewBtn.classList.add("active");
        grid.classList.remove("list-view");

        gridViewBtn.addEventListener("click", () => {
            grid.classList.remove("list-view");
            gridViewBtn.classList.add("active");
            listViewBtn.classList.remove("active");
        });

        listViewBtn.addEventListener("click", () => {
            grid.classList.add("list-view");
            listViewBtn.classList.add("active");
            gridViewBtn.classList.remove("active");
        });
    }
});
