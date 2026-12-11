
document.addEventListener("DOMContentLoaded", () => {
    const categoriesContainer = document.querySelector('.categories');
    const scrollLeftBtn = document.querySelector('.scroll-btn.left');
    const scrollRightBtn = document.querySelector('.scroll-btn.right');

    if (!categoriesContainer || !scrollLeftBtn || !scrollRightBtn) {
        console.log("❌ categories elements not found");
        return;
    }

    let scrollInterval;
    const originalItemsCount = 6;

    function duplicateRight() {
        const items = Array.from(categoriesContainer.children).slice(0, originalItemsCount);
        items.forEach(item => {
            const clone = item.cloneNode(true);
            categoriesContainer.appendChild(clone);
        });
    }

    function duplicateLeft() {
        const items = Array.from(categoriesContainer.children).slice(-originalItemsCount);
        items.forEach(item => {
            const clone = item.cloneNode(true);
            categoriesContainer.prepend(clone);
        });

        const sampleWidth = items[0].offsetWidth + 50;
        categoriesContainer.scrollLeft += sampleWidth * originalItemsCount;
    }

    scrollRightBtn.addEventListener('mouseenter', () => {
        clearInterval(scrollInterval);
        scrollInterval = setInterval(() => {
            categoriesContainer.scrollLeft += 4;
            if (categoriesContainer.scrollLeft + categoriesContainer.clientWidth >= categoriesContainer.scrollWidth - 10) {
                duplicateRight();
            }
        }, 10);
    });
    scrollRightBtn.addEventListener('mouseleave', () => clearInterval(scrollInterval));

    scrollLeftBtn.addEventListener('mouseenter', () => {
        clearInterval(scrollInterval);
        scrollInterval = setInterval(() => {
            categoriesContainer.scrollLeft -= 4;
            if (categoriesContainer.scrollLeft <= 0) {
                duplicateLeft();
            }
        }, 10);
    });
    scrollLeftBtn.addEventListener('mouseleave', () => clearInterval(scrollInterval));
});
