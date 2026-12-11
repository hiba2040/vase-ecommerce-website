document.addEventListener("DOMContentLoaded", () => {
    const footerContainer = document.getElementById("site-footer");
    if (!footerContainer) return;

    fetch("footer.html")
        .then(r => r.text())
        .then(html => {
            footerContainer.innerHTML = html;
        });
});
