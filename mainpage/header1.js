
window.API_BASE = "http://localhost/webproject/vase_api";


document.addEventListener("DOMContentLoaded", () => {
    const headerContainer = document.getElementById("site-header");
    if (!headerContainer) return;

    fetch("../mainpage/header1.html")
        .then(r => r.text())
        .then(html => {
            headerContainer.innerHTML = html;

            // عداد السلة
            if (typeof updateCartBadge === "function") updateCartBadge();

            initHeaderSearch();
            initHeaderCategories();
            initMobileMenu(); // ✅ مهم
        });
});


function initHeaderSearch() {
    const searchIcon    = document.getElementById("search-icon");
    const searchOverlay = document.getElementById("search-overlay");
    const closeSearch   = document.querySelector(".close-search");
    const searchInput   = document.getElementById("search-input");

    if (searchIcon && searchOverlay) {
        searchIcon.addEventListener("click", () => {
            searchOverlay.style.display = "flex";
            if (searchInput) searchInput.focus();
        });
    }

    if (closeSearch && searchOverlay) {
        closeSearch.addEventListener("click", () => {
            searchOverlay.style.display = "none";
        });

        window.addEventListener("click", (e) => {
            if (e.target === searchOverlay) {
                searchOverlay.style.display = "none";
            }
        });
    }
}


function initHeaderCategories() {
    const catCards = document.querySelectorAll("#site-header .dropdown-content .category");

    catCards.forEach(card => {
        const cat = card.dataset.category;
        if (!cat) return;

        card.addEventListener("click", () => {
            window.location.href = `shop.html?cat=${encodeURIComponent(cat)}`;
        });

        const viewBtn = card.querySelector(".view-btn");
        if (viewBtn) {
            viewBtn.addEventListener("click", (e) => {
                e.preventDefault();
                e.stopPropagation();
                window.location.href = `shop.html?cat=${encodeURIComponent(cat)}`;
            });
        }
    });
}


function initMobileMenu() {
    const btn = document.getElementById("mobileMenuBtn");
    const nav = document.getElementById("mobileNav");

    if (!btn || !nav) return;

    btn.addEventListener("click", (e) => {
        e.stopPropagation();
        nav.classList.toggle("open");
    });

    document.addEventListener("click", (e) => {
        if (!nav.contains(e.target) && e.target !== btn) {
            nav.classList.remove("open");
        }
    });
}

setTimeout(() => {
    if (typeof updateCartBadge === "function") updateCartBadge();
    if (typeof syncAllFavIcons === "function") syncAllFavIcons();
}, 0);

