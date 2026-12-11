
function qs(id){ return document.getElementById(id); }

async function fetchProductById(id){
    const res = await fetch(`${window.API_BASE
    }/get_product.php?id=${encodeURIComponent(id)}`);
    const data = await res.json();
    if(!res.ok) throw new Error(data.message || "Product not found");
    return data.product;
}

async function fetchProductsFromDB(){
    const res = await fetch(`${window.API_BASE}/get_products.php`);
    const data = await res.json();
    return data.products || [];
}
function absImgPath(p){
    if(!p) return "";
    p = String(p).trim();

    if(p.startsWith("/")) return p;
    if(p.startsWith("webproject/")) return "/" + p;
    return "/webproject/" + p.replace(/^\.?\//, "");
}


function absGallery(arr) {
    if (!Array.isArray(arr)) return [];
    return arr
        .filter(x => typeof x === "string" && x.includes("."))
        .map(absImgPath);
}


// للـ gallery array
function absGallery(arr) {
    if (!Array.isArray(arr)) return [];
    return arr.map(absImgPath);
}


document.addEventListener("DOMContentLoaded", async () => {
    const params = new URLSearchParams(location.search);
    const productId = Number(params.get("id") || 1);

    const mainImg    = qs("main-img");
    const titleEl    = qs("product-title");
    const priceEl    = qs("product-price");
    const totalEl    = qs("total-price");
    const qtyInput   = qs("qty-input");
    const thumbsWrap = qs("thumbs");
    const favBtn     = qs("fav-btn");
    const addBtn     = qs("add-to-cart-btn");
    const relatedBox = qs("related-products");

    try{
        const product = await fetchProductById(productId);

        titleEl.textContent = product.title || "";
        priceEl.textContent = "$" + Number(product.price || 0).toFixed(2);
        mainImg.src = absImgPath(product.main_image);


        mainImg.alt = product.title || "";
        const stock = Number(product.stock ?? 0);
        const out = stock <= 0;

        if (out) {
            // تعطيل التحكم بالكمية
            qtyInput.value = 1;
            qtyInput.disabled = true;

            document.querySelectorAll(".qty-btn").forEach(b => b.disabled = true);

            // تعطيل زر الإضافة
            addBtn.disabled = true;
            addBtn.textContent = "Out of Stock";

            // (اختياري) نص صغير تحت الزر إذا عندك عنصر له id="stock-note"
            const note = document.getElementById("stock-note");
            if (note) note.textContent = "This item is currently sold out.";
        }

        // thumbs
        thumbsWrap.innerHTML = "";
        absGallery(product.gallery).forEach(src => {

            const img = document.createElement("img");
            img.src = src;
            img.className = "thumb-img";
            img.addEventListener("click", () => (mainImg.src = src));
            thumbsWrap.appendChild(img);
        });

        // qty + total
        function updateTotal() {
            let qty = parseInt(qtyInput.value, 10);
            if (isNaN(qty) || qty < 1) qty = 1;

            // ✅ لا تسمحي بطلب أكثر من المتوفر
            if (!out) qty = Math.min(qty, stock || qty);

            qtyInput.value = qty;
            totalEl.textContent = "$" + (qty * Number(product.price || 0)).toFixed(2);
        }

        qtyInput.value = 1;
        updateTotal();

        document.querySelectorAll(".qty-btn").forEach(btn => {
            btn.type = "button";
            btn.addEventListener("click", () => {
                if (out) return;

                const change = parseInt(btn.dataset.change, 10);
                qtyInput.value = Math.max(1, (parseInt(qtyInput.value,10)||1) + change);
                updateTotal();
            });
        });

        qtyInput.addEventListener("input", updateTotal);

        // fav button (القلب اللي جنب add)
        if (favBtn){
            favBtn.type = "button";
            const icon = favBtn.querySelector("i") || favBtn.appendChild(document.createElement("i"));
            function paint(){
                icon.className = `${isFav(productId) ? "fa-solid" : "fa-regular"} fa-heart`;
            }
            paint();
            favBtn.addEventListener("click", () => {
                toggleFav(productId);
                paint();
            });
        }

        // add to cart
        addBtn.type = "button";
        addBtn.addEventListener("click", () => {
            if (out) return;

            let qty = parseInt(qtyInput.value, 10);
            if (isNaN(qty) || qty < 1) qty = 1;

            qty = Math.min(qty, stock || qty); // ✅ سقف الكمية بالستوك

            addToCartById(productId, qty);
            updateCartBadge();
            showCartToast("Added successfully ✓");
        });


        // Related
        if (relatedBox){
            const all = await fetchProductsFromDB();
            relatedBox.innerHTML = "";

            const rel = all
                .filter(p => Number(p.id) !== productId)
                .filter(p => (p.section || "") === (product.section || ""))
                .slice(0, 4);

            const finalList = rel.length ? rel : all.filter(p => Number(p.id) !== productId).slice(0,4);
            finalList.forEach(p => relatedBox.appendChild(createProductCardDB(p)));

            syncAllFavIcons();
        }

        updateCartBadge();

    } catch(e){
        console.error(e);
        document.body.innerHTML = `<h2 style="text-align:center;margin-top:50px">Product not found</h2>`;
    }
});
