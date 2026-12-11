document.addEventListener('DOMContentLoaded', () => {

    /* ===============================
       LOADING → LOGIN
    =============================== */
    const loading   = document.getElementById('loading-screen');
    const authPopup = document.getElementById('auth-popup');
    const container = document.querySelector('#auth-popup .container');

    if (loading && authPopup) {
        setTimeout(() => {
            loading.classList.add('slide-down');

            setTimeout(() => {
                loading.remove();
                authPopup.style.display = 'flex';
            }, 700);
        }, 1200);
    }

    /* ===============================
       LOGIN / REGISTER SWITCH
    =============================== */
    const loginLink    = document.querySelector('.SignInLink');
    const registerLink = document.querySelector('.SignUpLink');

    if (registerLink) {
        registerLink.addEventListener('click', e => {
            e.preventDefault();
            container.classList.add('active');
        });
    }

    if (loginLink) {
        loginLink.addEventListener('click', e => {
            e.preventDefault();
            container.classList.remove('active');
        });
    }

    /* ===============================
       VIEWS
    =============================== */
    const loginView  = document.querySelector('.login-view');
    const forgotView = document.querySelector('.forgot-view');
    const resetView  = document.querySelector('.reset-view');

    const forgotLink = document.querySelector('.ForgotLink');
    const backLinks  = document.querySelectorAll('.BackToLogin');

    function show(view) {
        loginView.classList.remove('active');
        forgotView.classList.remove('active');
        resetView.classList.remove('active');
        view.classList.add('active');
    }

    forgotLink.addEventListener('click', e => {
        e.preventDefault();
        show(forgotView);
    });

    backLinks.forEach(link => {
        link.addEventListener('click', e => {
            e.preventDefault();
            show(loginView);
        });
    });

    /* ===============================
       FORGOT PASSWORD
    =============================== */
    const forgotBtn  = document.querySelector('.forgot-btn');
    const successMsg = document.getElementById('emailSuccess');
    const codeBox    = document.querySelector('.code-box');

    let codeSent = false;

    forgotBtn.addEventListener('click', e => {
        e.preventDefault();

        const email = document.querySelector('.forgot-view input[name="email"]').value;
        const code  = document.querySelector('.code-box input[name="code"]').value;

        if (!codeSent) {
            fetch("../backend/send_code.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: `email=${encodeURIComponent(email)}`
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        successMsg.style.display = 'block';
                        codeBox.style.display = 'block';
                        forgotBtn.textContent = 'Verify Code';
                        codeSent = true;
                    } else {
                        alert(data.message);
                    }
                });

        } else {
            fetch("../backend/verify_code.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: `email=${encodeURIComponent(email)}&code=${encodeURIComponent(code)}`
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        show(resetView);
                    } else {
                        alert("Invalid or expired code");
                    }
                });
        }
    });

    /* ===============================
       RESET PASSWORD
    =============================== */
    const resetBtn = document.querySelector('.reset-btn');

    resetBtn.addEventListener('click', e => {
        e.preventDefault();

        const email = document.querySelector('.forgot-view input[name="email"]').value;
        const pass1 = document.querySelector('.reset-view input[name="new_password"]').value;
        const pass2 = document.querySelector('.reset-view input[name="confirm_password"]').value;

        if (pass1 !== pass2) {
            alert("Passwords do not match");
            return;
        }

        fetch("../backend/reset_password.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `email=${encodeURIComponent(email)}&password=${encodeURIComponent(pass1)}`
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const msg = document.getElementById("resetSuccess");
                    msg.style.display = "block";

                    // 🔁 رجوع تلقائي للـ login
                    setTimeout(() => {
                        show(loginView);
                    }, 2000);
                } else {
                    alert("Failed to reset password");
                }
            });
    });


    /* ===============================
       LOGIN
    =============================== */
    const loginBtn = document.querySelector('.login-view .btn');

    loginBtn.addEventListener('click', function (e) {
        e.preventDefault();

        const username = document.querySelector('.login-view input[name="username"]').value;
        const password = document.querySelector('.login-view input[name="password"]').value;

        fetch("../backend/login.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: `username=${encodeURIComponent(username)}&password=${encodeURIComponent(password)}`
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    window.location.href = "manager-dashboard.php";
                } else if (data.message === "not_approved") {
                    alert("Your account is not approved yet");
                } else {
                    alert("Invalid login");
                }
            })
            .catch(err => console.error(err));
    });



});

/* ===============================
   REGISTER
=============================== */
document.getElementById("registerForm").addEventListener("submit", function (e) {
    e.preventDefault();

    const formData = new FormData(this);

    fetch("../backend/register.php", {
        method: "POST",
        body: formData
    })
        .then(res => res.text())
        .then(data => {
            const msg = document.getElementById("registerMsg");
            msg.innerText = data;
            msg.style.display = "block";
        });
});
