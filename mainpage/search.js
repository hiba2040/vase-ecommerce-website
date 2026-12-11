document.addEventListener("DOMContentLoaded", () => {
    const headerContainer = document.getElementById("site-header");
    if (!headerContainer) return;

    const observer = new MutationObserver(() => {
        const searchIcon  = document.getElementById("search-icon");
        const overlay     = document.getElementById("search-overlay");
        const form        = document.getElementById("search-form");
        const input       = document.getElementById("search-input");
        const resultsGrid = document.getElementById("search-results");
        const closeSearch = overlay?.querySelector(".close-search");

        if (!searchIcon || !overlay || !form || !input || !resultsGrid || !closeSearch) return;

        // ✅ لا نربط مرتين
        if (overlay.dataset.bound === "1") return;
        overlay.dataset.bound = "1";

        observer.disconnect();

        // فتح البحث
        searchIcon.addEventListener("click", async () => {
            overlay.style.display = "flex";
            input.value = "";
            resultsGrid.innerHTML = "";
            input.focus();
        });

        // إغلاق
        closeSearch.addEventListener("click", () => (overlay.style.display = "none"));
        window.addEventListener("click", (e) => {
            if (e.target === overlay) overlay.style.display = "none";
        });

        // ✅ بحث DB
        form.addEventListener("submit", async (e) => {
            e.preventDefault();

            const term = input.value.trim().toLowerCase();
            resultsGrid.innerHTML = "";
            if (!term) return;

            // لازم تكون موجودة من render.js
            if (typeof fetchProductsFromDB !== "function") {
                console.error("fetchProductsFromDB is not defined. Load render.js BEFORE search.js");
                return;
            }
            if (typeof createProductCard !== "function") {
                console.error("createProductCard is not defined. Load render.js BEFORE search.js");
                return;
            }

            let list = [];
            try {
                list = await fetchProductsFromDB();
            } catch (err) {
                console.error("Failed to fetch products:", err);
                return;
            }

            const matches = list.filter(p => {
                const title = String(p.title || "").toLowerCase();
                const section = String(p.section || "").toLowerCase();
                const cats = Array.isArray(p.categories) ? p.categories.map(x => String(x).toLowerCase()) : [];
                return title.includes(term) || section.includes(term) || cats.some(c => c.includes(term));
            });

            if (!matches.length) {
                resultsGrid.innerHTML = `<p style="opacity:.7;text-align:center;width:100%">No results found.</p>`;
                return;
            }

            matches.forEach(p => resultsGrid.appendChild(createProductCard(p)));

            if (typeof syncAllFavIcons === "function") syncAllFavIcons();
            if (typeof updateCartBadge === "function") updateCartBadge();
        });
    });

    observer.observe(headerContainer, { childList: true, subtree: true });
});
