document.addEventListener("DOMContentLoaded", () => {

    // ===== EDIT MODAL ELEMENTS =====
    const editModal     = document.getElementById("editModal");
    const editUserId    = document.getElementById("editUserId");
    const editUsername  = document.getElementById("editUsername");
    const editEmail     = document.getElementById("editEmail");

    const saveEditBtn   = document.getElementById("saveEdit");
    const closeEditBtn  = document.getElementById("closeEdit");

    // ===== RESET MODAL ELEMENTS =====
    const resetModal    = document.getElementById("resetModal");
    const saveResetBtn  = document.getElementById("saveReset");
    const closeResetBtn = document.getElementById("closeReset");

    // ===== CLOSE EDIT =====
    closeEditBtn?.addEventListener("click", (e) => {
        e.preventDefault();
        editModal.classList.remove("show");
    });

    // ===== SAVE EDIT =====
    saveEditBtn?.addEventListener("click", async (e) => {
        e.preventDefault();

        const id       = editUserId.value;
        const username = editUsername.value.trim();
        const email    = editEmail.value.trim();
        const source   = editModal.dataset.source; // users/managers

        if (!id || !username || !email || !source) {
            alert("Missing data");
            return;
        }

        const res = await fetch("../backend/edit_user.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id, username, email, source })
        });

        // مهم: لو PHP طلع Warning قبل JSON، هذا السطر بيفشل… عشان هيك نقرأ النص أولاً
        const text = await res.text();
        let data;
        try { data = JSON.parse(text); }
        catch (err) {
            console.log("RAW RESPONSE:", text);
            alert("Server response is not JSON. Check PHP warnings/errors in response (Console).");
            return;
        }

        alert(data.message);
        if (data.success) location.reload();
    });

    // ===== CLOSE RESET =====
    closeResetBtn?.addEventListener("click", (e) => {
        e.preventDefault();
        resetModal.classList.remove("show");
    });

    // ===== SAVE RESET =====
    saveResetBtn?.addEventListener("click", async (e) => {
        e.preventDefault();

        const id      = document.getElementById("resetUserId").value;
        const pass1   = document.getElementById("newPassword").value;
        const pass2   = document.getElementById("confirmPassword").value;
        const source  = resetModal.dataset.source;

        if (!id || !pass1 || !pass2 || !source) return alert("Fill all fields");
        if (pass1 !== pass2) return alert("Passwords do not match");

        const res = await fetch("../backend/reset_user_password.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id, password: pass1, source })
        });

        const text = await res.text();
        let data;
        try { data = JSON.parse(text); }
        catch (err) {
            console.log("RAW RESPONSE:", text);
            alert("Server response is not JSON. Check PHP warnings/errors in response (Console).");
            return;
        }

        alert(data.message);
        if (data.success) resetModal.classList.remove("show");
    });

});


/* ================= GLOBAL FUNCTIONS (HTML onclick calls them) ================= */

// role عندك قيمته customer/admin/manager... الخ
function roleToSource(role) {
    role = String(role || "").toLowerCase();
    // أي شيء مش customer يعتبر مدير
    return (role === "customer" || role === "user") ? "users" : "managers";
}

window.openEditModal = function (id, role, name, email) {
    const modal = document.getElementById("editModal");
    document.getElementById("editUserId").value   = id;
    document.getElementById("editUsername").value = name;
    document.getElementById("editEmail").value    = email;

    modal.dataset.source = roleToSource(role);   // ✅ أهم سطر
    modal.classList.add("show");
};

window.openResetModal = function (id, role) {
    const modal = document.getElementById("resetModal");
    document.getElementById("resetUserId").value = id;

    modal.dataset.source = roleToSource(role);   // ✅ أهم سطر
    modal.classList.add("show");
};

window.deleteUser = async function (id, role) {
    if (!confirm("Are you sure you want to delete?")) return;

    const source = roleToSource(role);

    const res = await fetch("../backend/delete_user.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ id, source })
    });

    const text = await res.text();
    let data;
    try { data = JSON.parse(text); }
    catch (err) {
        console.log("RAW RESPONSE:", text);
        alert("Server response is not JSON. Check PHP warnings/errors in response (Console).");
        return;
    }

    alert(data.message);
    if (data.success) location.reload();
};
function approveUser(userId) {
    if (!confirm("Approve this account?")) return;

    fetch('../backend/approve_manager.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `id=${userId}`
    })
        .then(res => {
            if (!res.ok) throw new Error('Request failed');
            return res.text();
        })
        .then(() => location.reload())
        .catch(err => alert(err.message));
}

function rejectUser(userId) {
    if (!confirm("Reject this account?")) return;

    fetch('../backend/reject_manager.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `id=${userId}`
    })
        .then(res => {
            if (!res.ok) throw new Error('Request failed');
            return res.text();
        })
        .then(() => location.reload())
        .catch(err => alert(err.message));
}


function rejectUser(userId) {
    if (!confirm("Reject this account?")) return;

    fetch('../backend/reject_manager.php', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: `id=${userId}`
    })
        .then(() => location.reload());
}
