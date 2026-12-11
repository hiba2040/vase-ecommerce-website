
const productId = new URLSearchParams(location.search).get("id") || "1";

async function me() {
    const res = await fetch(`${API_BASE}/me.php`, { credentials: "include" });
    return res.json();
}

async function loadReviews() {
    const res = await fetch(`${API_BASE}/get_reviews.php?product_id=${productId}`, {
        credentials: "include"
    });
    const data = await res.json();

    const avgEl = document.getElementById("avgRating");
    const countEl = document.getElementById("reviewsCount");
    if (avgEl) avgEl.textContent = Number(data.summary.avg).toFixed(1);
    if (countEl) countEl.textContent = data.summary.count;

    const list = document.getElementById("reviewsList");
    if (!list) return;

    list.innerHTML = "";

    if (!data.reviews || !data.reviews.length) {
        list.innerHTML = `<p style="opacity:.7;">No reviews yet.</p>`;
        return;
    }

    data.reviews.forEach(r => {
        const card = document.createElement("div");
        card.className = "review-card";
        const date = new Date(r.created_at).toLocaleDateString();

        card.innerHTML = `
      <div class="review-top">
        <div>
          <div class="review-user">${escapeHtml(r.username)}</div>
          <div class="review-date">${date}</div>
        </div>
        <div class="review-stars">${starsString(r.rating)}</div>
      </div>
      <div class="review-text">${escapeHtml(r.comment)}</div>
    `;
        list.appendChild(card);
    });
}

function starsString(r) {
    r = Number(r) || 0;
    return "★★★★★".slice(0, r) + "☆☆☆☆☆".slice(0, 5 - r);
}

function escapeHtml(str) {
    return String(str)
        .replaceAll("&", "&amp;")
        .replaceAll("<", "&lt;")
        .replaceAll(">", "&gt;");
}

function setStarPicker(value) {
    const picker = document.getElementById("starPicker");
    const hint = document.getElementById("starHint");
    if (!picker || !hint) return;

    picker.dataset.value = String(value);

    picker.querySelectorAll(".star").forEach(btn => {
        const s = Number(btn.dataset.star);
        btn.classList.toggle("active", s <= value);
    });

    hint.textContent = value ? `${value} / 5` : "Select rating";
}

async function postReview(rating, comment) {
    const res = await fetch(`${API_BASE}/add_review.php`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        credentials: "include",
        body: JSON.stringify({ product_id: Number(productId), rating, comment })
    });

    const data = await res.json().catch(() => ({}));
    if (!res.ok) throw new Error(data.message || "Failed");
    return data;
}

document.addEventListener("DOMContentLoaded", async () => {
    // لو الصفحة ما فيها reviewsSection لا تشتغل
    if (!document.getElementById("reviewsSection")) return;

    // star picker
    setStarPicker(0);
    const picker = document.getElementById("starPicker");
    if (picker) {
        picker.addEventListener("click", (e) => {
            const btn = e.target.closest(".star");
            if (!btn) return;
            setStarPicker(Number(btn.dataset.star));
        });
    }

    // auth show/hide
    const info = await me().catch(() => ({ loggedIn: false }));

    const loginBox = document.getElementById("loginRequiredBox");
    const reviewForm = document.getElementById("reviewForm");

    if (loginBox) loginBox.style.display = info.loggedIn ? "none" : "block";
    if (reviewForm) reviewForm.style.display = info.loggedIn ? "block" : "none";


    document.addEventListener("DOMContentLoaded", () => {
        const goLoginBtn = document.getElementById("goLoginBtn");

        if (!goLoginBtn) return;

        goLoginBtn.addEventListener("click", (e) => {
            e.preventDefault();

            const authPopup = document.getElementById("auth-popup");
            const authContainer = authPopup?.querySelector(".container");

            if (!authPopup) return;

            // افتح الـ popup
            authPopup.style.display = "flex";

            // تأكدي إنو وضع Login مش SignUp
            if (authContainer) {
                authContainer.classList.remove("active");
            }
        });
    });

    // load reviews
    await loadReviews();

    // submit review (أفضل من click)
    if (reviewForm) {
        reviewForm.addEventListener("submit", async (e) => {
            e.preventDefault();

            const note = document.getElementById("formNote");
            if (note) note.textContent = "";

            const rating = Number(document.getElementById("starPicker")?.dataset.value || "0");
            const comment = document.getElementById("reviewText")?.value.trim() || "";

            if (rating < 1 || rating > 5) {
                if (note) note.textContent = "اختاري تقييم من 1 إلى 5";
                return;
            }
            if (comment.length < 2) {
                if (note) note.textContent = "اكتبي تعليق بسيط";
                return;
            }

            try {
                await postReview(rating, comment);
                const txt = document.getElementById("reviewText");
                if (txt) txt.value = "";
                setStarPicker(0);
                if (note) note.textContent = "Posted ✅";
                await loadReviews();
            } catch (err) {
                if (note) note.textContent = err.message || "Failed";
            }
        });
    }
});
