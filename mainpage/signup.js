// signup.js
window.API_BASE = window.API_BASE || "http://localhost/webproject/vase_api";
window.API = window.API || window.API_BASE;

/* ---------------- API ---------------- */

async function apiSignup(username, email, password) {
    const res = await fetch(`${window.API}/signup.php`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        credentials: "include",
        body: JSON.stringify({ username, email, password }),
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) throw new Error(data.message || "Signup failed");
    return data;
}

async function apiLogin(username, password) {
    const res = await fetch(`${window.API}/login.php`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        credentials: "include",
        body: JSON.stringify({ username, password }),
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) throw new Error(data.message || "Login failed");
    return data;
}

async function apiMe() {
    const res = await fetch(`${window.API}/me.php`, { credentials: "include" });
    return res.json().catch(() => ({ loggedIn: false }));
}

async function apiLogout() {
    const res = await fetch(`${window.API}/logout.php`, { credentials: "include" });

    await updateAuthUI();
    return res.json().catch(() => ({}));



}

async function apiGetState() {
    const res = await fetch(`${window.API}/get_state.php`, { credentials: "include" });
    return res.json().catch(() => ({}));
}

async function apiSaveState(state) {
    const res = await fetch(`${window.API}/save_state.php`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        credentials: "include",
        body: JSON.stringify({ state }),
    });
    return res.json().catch(() => ({}));
}

/* ---------------- State helpers ---------------- */

async function loadUserStateFromDB() {
    const data = await apiGetState();

    // بعض النسخ ترجع loggedIn / وبعضها logged_in
    const logged = !!(data.loggedIn || data.logged_in);
    if (!logged) return;

    // يدعم state أو state_json
    let state = data.state || null;
    if (!state && data.state_json) {
        try { state = JSON.parse(data.state_json); } catch { state = {}; }
    }
    state = state || {};

    localStorage.setItem("favorites_ids", JSON.stringify(state.favorites_ids || []));
    localStorage.setItem("cart_items", JSON.stringify(state.cart_items || []));

    if (typeof updateCartBadge === "function") updateCartBadge();
    if (typeof syncAllFavIcons === "function") syncAllFavIcons();
}

async function saveUserStateToDB() {
    const state = {
        favorites_ids: JSON.parse(localStorage.getItem("favorites_ids") || "[]"),
        cart_items: JSON.parse(localStorage.getItem("cart_items") || "[]"),
    };
    await apiSaveState(state);
}

function clearGuestState() {
    localStorage.setItem("favorites_ids", "[]");
    localStorage.setItem("cart_items", "[]");

    if (typeof updateCartBadge === "function") updateCartBadge();
    if (typeof syncAllFavIcons === "function") syncAllFavIcons();
}

/* ---------------- UI ---------------- */
async function updateAuthUI() {
    const root = document.getElementById("site-header") || document;

    // user icon (حسب اللي عندك)
    const userIcon =
        root.querySelector("#userIcon") ||
        root.querySelector('img[alt="User"]') ||
        root.querySelector(".user-icon");   // إذا عندك كلاس

    // logout icon
    const logoutIcon = root.querySelector("#logoutIcon");

    if (!logoutIcon || !userIcon) return;

    const info = await apiMe().catch(() => ({ loggedIn: false }));

    if (info.loggedIn) {
        userIcon.style.display = "none";
        logoutIcon.style.display = "inline-block";
    } else {
        userIcon.style.display = "inline-block";
        logoutIcon.style.display = "none";
    }
}


function bindLogoutIcon() {
    const root = document.getElementById("site-header") || document;

    const logoutIcon =
        root.querySelector("#logoutIcon") || document.getElementById("logoutIcon");

    if (!logoutIcon || logoutIcon.dataset.bound === "1") return;
    logoutIcon.dataset.bound = "1";

    logoutIcon.addEventListener("click", async (e) => {
        e.preventDefault();
        e.stopPropagation();

        try {
            await saveUserStateToDB();
            await apiLogout();

            await updateAuthUI();
            clearGuestState();
            location.reload();
        } catch (err) {
            console.error(err);
        }
    });
}

/* ---------------- Popup binding ---------------- */

function initAuthPopup() {
    const authPopup = document.getElementById("auth-popup");
    const authContainer = document.querySelector("#auth-popup .container");
    const closeAuth = document.querySelector("#auth-popup .close-auth");
    const userIcon = document.querySelector('img[alt="User"]');

    if (!authPopup || !authContainer || !userIcon) return;

    if (authPopup.dataset.bound === "1") return;
    authPopup.dataset.bound = "1";

    // msg box
    let msgBox = document.querySelector("#auth-popup .auth-msg");
    if (!msgBox) {
        msgBox = document.createElement("div");
        msgBox.className = "auth-msg";
        msgBox.style.marginTop = "10px";
        msgBox.style.fontSize = "14px";
        msgBox.style.textAlign = "center";
        authContainer.appendChild(msgBox);
    }

    const showMsg = (t, ok = false) => {
        msgBox.textContent = t || "";
        msgBox.style.color = ok ? "green" : "crimson";
    };

    const openPopup = () => (authPopup.style.display = "flex");
    const closePopup = () => (authPopup.style.display = "none");

    // user icon -> open popup فقط
    userIcon.addEventListener("click", (e) => {
        e.preventDefault();
        e.stopPropagation();
        openPopup();
    });

    // close
    closeAuth?.addEventListener("click", (e) => {
        e.preventDefault();
        e.stopPropagation();
        closePopup();
    });

    authPopup.addEventListener("click", (e) => {
        if (e.target === authPopup) closePopup();
    });

    // switch SignUp/SignIn
    authPopup.addEventListener("click", (e) => {
        if (e.target.closest(".SignUpLink")) {
            e.preventDefault();
            authContainer.classList.add("active");
        }
        if (e.target.closest(".SignInLink")) {
            e.preventDefault();
            authContainer.classList.remove("active");
        }
    });

    // submit (Login/Register) delegation
    authPopup.addEventListener("submit", async (e) => {
        e.preventDefault();
        showMsg("");

        const form = e.target;

        // LOGIN
        if (form.closest(".form-box.Login")) {
            const username = form.querySelector("input[type='text']")?.value.trim() || "";
            const password = form.querySelector("input[type='password']")?.value || "";

            try {
                await apiLogin(username, password);


                await loadUserStateFromDB();
                await updateAuthUI();// ✅ يرجّع fav/cart القديم
                showMsg("Logged in ✅", true);
                closePopup();
                await updateAuthUI();
                location.reload();
            } catch (err) {
                showMsg(err.message || "Login failed");
            }
            return;
        }

        // REGISTER
        if (form.closest(".form-box.Register")) {
            const username = form.querySelector("input[type='text']")?.value.trim() || "";
            const email = form.querySelector("input[type='email']")?.value.trim() || "";
            const password = form.querySelector("input[type='password']")?.value || "";

            try {
                await apiSignup(username, email, password);
                showMsg("Signed up ✅", true);
                closePopup();
                location.reload();
            } catch (err) {
                showMsg(err.message || "Signup failed");
            }
        }
    });

    function initForgotPassword() {
        const authPopup = document.getElementById("auth-popup");
        if (!authPopup) return;

        const loginBox = authPopup.querySelector(".form-box.Login");
        const forgotBox = authPopup.querySelector(".form-box.Forgot");
        if (!loginBox || !forgotBox) return;

        let step = 1; // 1=Send, 2=Verify, 3=Reset

        authPopup.addEventListener("click", async (e) => {

            // فتح صفحة forgot
            if (e.target.closest(".ForgotLink")) {
                e.preventDefault();
                loginBox.style.display = "none";
                forgotBox.style.display = "block";
                return;
            }

            // رجوع للّوجين + reset الحالة
            if (e.target.closest(".BackToLogin")) {
                e.preventDefault();
                forgotBox.style.display = "none";
                loginBox.style.display = "block";

                step = 1;

                const codeBox  = forgotBox.querySelector(".code-box");
                const resetBox = forgotBox.querySelector(".reset-box");
                if (resetBox) {
                    resetBox.style.display = "block";
                    requestAnimationFrame(() => resetBox.classList.add("show")); // ✅
                }

                if (codeBox) {
                    codeBox.classList.remove("show");
                    codeBox.style.display = "none";
                }

                const btn = forgotBox.querySelector(".forgot-btn");
                if (btn) btn.textContent = "Send Code";

                const emailInput = forgotBox.querySelector('input[name="fp_email"]');
                const codeInput  = forgotBox.querySelector('input[name="fp_code"]');
                const passInput  = forgotBox.querySelector('input[name="fp_newpass"]');
                if (emailInput) emailInput.value = "";
                if (codeInput) codeInput.value = "";
                if (passInput) passInput.value = "";

                return;
            }


            // كبسة الزر الرئيسي (Send/Verify/Reset)
            const btn = e.target.closest(".forgot-btn");
            if (!btn) return;

            e.preventDefault();

            const email = forgotBox.querySelector('input[name="fp_email"]')?.value.trim();
            const code = forgotBox.querySelector('input[name="fp_code"]')?.value.trim();
            const pass = forgotBox.querySelector('input[name="fp_newpass"]')?.value;

            if (!email) return alert("Enter your email");

            // ===== Step 1: Send code =====
            if (step === 1) {
                const res = await fetch(`${window.API}/user_send_code.php`, {
                    method: "POST",
                    headers: {"Content-Type": "application/x-www-form-urlencoded"},
                    body: `email=${encodeURIComponent(email)}`
                });

                const data = await res.json().catch(() => ({}));
                if (!res.ok || !data.success) return alert(data.message || `Failed (HTTP ${res.status})`);

                const codeBox = forgotBox.querySelector(".code-box");
                if (codeBox)codeBox.style.display = "block";
                requestAnimationFrame(() => codeBox.classList.add("show"));


                btn.textContent = "Verify Code";
                step = 2;
                alert("Code sent ✅ (check your email)");
                return;
            }

            // ===== Step 2: Verify code =====
            if (step === 2) {
                if (!code) return alert("Enter the code");

                const res2 = await fetch(`${window.API}/user_verify_code.php`, {
                    method: "POST",
                    headers: {"Content-Type": "application/x-www-form-urlencoded"},
                    body: `email=${encodeURIComponent(email)}&code=${encodeURIComponent(code)}`
                });

                const data2 = await res2.json().catch(() => ({}));
                if (!res2.ok || !data2.success) return alert(data2.message || `Invalid (HTTP ${res2.status})`);

                const resetBox = forgotBox.querySelector(".reset-box");
                if (resetBox) {
                    resetBox.style.display = "block";

                    requestAnimationFrame(() => resetBox.classList.add("show"));
                }

                btn.textContent = "Reset Password";
                step = 3;
                alert("Verified ✅ Now enter a new password");
                return;
            }

            // ===== Step 3: Reset password =====
            if (step === 3) {
                if (!pass || pass.length < 6) return alert("Password must be at least 6 characters");

                const res3 = await fetch(`${window.API}/user_password_resets.php`, {
                    method: "POST",
                    headers: {"Content-Type": "application/x-www-form-urlencoded"},
                    body: `email=${encodeURIComponent(email)}&code=${encodeURIComponent(code)}&password=${encodeURIComponent(pass)}`
                });

                const data3 = await res3.json().catch(() => ({}));
                if (!res3.ok || !data3.success) return alert(data3.message || `Reset failed (HTTP ${res3.status})`);

                alert("Password updated ✅");
                // رجوع للّوجين
                forgotBox.style.display = "none";
                loginBox.style.display = "block";
                step = 1;
                btn.textContent = "Send Code";
                return;
            }
        });
    }

    initForgotPassword();
}

    /* ---------------- Logout icon binding ---------------- */


/* ---------------- Boot ---------------- */

document.addEventListener("DOMContentLoaded", () => {
    initAuthPopup();
    updateAuthUI();
    bindLogoutIcon();

    // لو الهيدر بينحقن لاحقاً داخل #site-header
    const holder = document.getElementById("site-header");
    if (holder) {
        const obs = new MutationObserver(() => {
            initAuthPopup();
            updateAuthUI();
            bindLogoutIcon();
        });
        obs.observe(holder, { childList: true, subtree: true });
    }
});
// خلي API global (بدون re-declare)
window.API_BASE = window.API_BASE || "http://localhost/webproject/vase_api";
window.API      = window.API      || window.API_BASE;

async function apiMe() {
    const res = await fetch(`${window.API}/me.php`, { credentials: "include" });
    return res.json().catch(() => ({ loggedIn: false }));
}
async function apiLogout() {
    const res = await fetch(`${window.API}/logout.php`, { credentials: "include" });
    return res.json().catch(() => ({}));
}

// ✅ ربط كبسات الهيدر على مستوى الصفحة (يشتغل حتى لو الهيدر انحقن بعدين)
document.addEventListener("click", async (e) => {
    const userBtn   = e.target.closest("#userIcon, img[alt='User']");
    const logoutBtn = e.target.closest("#logoutIcon");

    // كبسة user
    if (userBtn) {
        e.preventDefault();
        e.stopPropagation();

        const info = await apiMe();
        if (!info.loggedIn) {
            const popup = document.getElementById("auth-popup");
            if (popup) popup.style.display = "flex";
        }
        return;
    }

    // كبسة logout
    if (logoutBtn) {
        e.preventDefault();
        e.stopPropagation();

        // ✅ احفظ state قبل الخروج إذا عندك saveUserStateToDB
        if (typeof saveUserStateToDB === "function") {
            await saveUserStateToDB();
        }

        await apiLogout();

        // guest يرجع فاضي
        localStorage.setItem("favorites_ids", "[]");
        localStorage.setItem("cart_items", "[]");

        location.reload();
    }
});
document.addEventListener("DOMContentLoaded", () => {
    if (typeof initAuthPopup === "function") initAuthPopup();
});
