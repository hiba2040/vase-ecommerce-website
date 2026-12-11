document.addEventListener("DOMContentLoaded", () => {
    const catCards = document.querySelectorAll(".category");

    catCards.forEach(card => {
        const cat = (card.dataset.category || "").toLowerCase();
        if (!cat) return;

        const go = () => {
            window.location.href = `shop.html?cat=${encodeURIComponent(cat)}`;
        };


        card.addEventListener("click", go);


        const viewLink = card.querySelector(".overlay a");
        if (viewLink) {
            viewLink.addEventListener("click", (e) => {
                e.preventDefault();
                e.stopPropagation();
                go();
            });
        }
    });
});
