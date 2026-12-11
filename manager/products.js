/* ===============================
   EDIT PRODUCT
================================ */
// للـ ADD
let addGalleryFiles = [];

// للـ EDIT
let editOldGallery = [];   // صور جاية من DB (strings)
let editNewGallery = [];   // صور جديدة (Files)
function renderAddGallery() {
    const container = document.getElementById('addGalleryPreview');
    container.innerHTML = "";

    addGalleryFiles.forEach((file, index) => {
        const reader = new FileReader();
        reader.onload = e => {
            const wrap = document.createElement('div');
            wrap.className = "preview-wrapper";

            const img = document.createElement('img');
            img.src = e.target.result;

            const btn = document.createElement('button');
            btn.className = "remove-img";
            btn.innerText = "✕";
            btn.onclick = () => {
                addGalleryFiles.splice(index, 1);
                updateAddGalleryInput();
                renderAddGallery();
            };

            wrap.appendChild(img);
            wrap.appendChild(btn);
            container.appendChild(wrap);
        };
        reader.readAsDataURL(file);
    });
}
function renderEditGallery() {
    const container = document.getElementById('galleryPreview');
    container.innerHTML = "";

    // الصور القديمة
    editOldGallery.forEach((path, index) => {
        const wrap = document.createElement('div');
        wrap.className = "preview-wrapper";

        const img = document.createElement('img');
        img.src = path;

        const btn = document.createElement('button');
        btn.className = "remove-img";
        btn.innerText = "✕";
        btn.onclick = () => {
            editOldGallery.splice(index, 1);
            renderEditGallery();
        };

        wrap.appendChild(img);
        wrap.appendChild(btn);
        container.appendChild(wrap);
    });

    // الصور الجديدة
    editNewGallery.forEach((file, index) => {
        const reader = new FileReader();
        reader.onload = e => {
            const wrap = document.createElement('div');
            wrap.className = "preview-wrapper";

            const img = document.createElement('img');
            img.src = e.target.result;

            const btn = document.createElement('button');
            btn.className = "remove-img";
            btn.innerText = "✕";
            btn.onclick = () => {
                editNewGallery.splice(index, 1);
                updateEditGalleryInput();
                renderEditGallery();
            };

            wrap.appendChild(img);
            wrap.appendChild(btn);
            container.appendChild(wrap);
        };
        reader.readAsDataURL(file);
    });
}

function updateAddGalleryInput() {
    const dt = new DataTransfer();
    addGalleryFiles.forEach(f => dt.items.add(f));
    document.getElementById('addGalleryImages').files = dt.files;
}

function openEditProduct(btn) {

    const product = JSON.parse(btn.dataset.product);
    console.log(product);

    document.getElementById('editProductModal').classList.add('show');

    document.getElementById('editProductId').value = product.id;
    document.getElementById('editTitle').value     = product.title;
    document.getElementById('editPrice').value     = product.price;
    document.getElementById('editSection').value   = product.section;
    document.getElementById('editStock').value     = product.stock;
    document.getElementById('editTopSeller').checked = product.is_top_seller == 1;

    /* ========= Main Image ========= */
    const mainPreview = document.getElementById('mainImagePreview');
    if (product.main_image) {
        mainPreview.src =product.main_image;
        mainPreview.style.display = "block";
    }

    /* ========= Gallery ========= */
    editOldGallery = [];
    editNewGallery = [];

    if (product.gallery) {
        try {
            editOldGallery = JSON.parse(product.gallery);
        } catch {}
    }

    renderEditGallery();

}


function closeEditProduct() {
    document.getElementById('editProductModal').classList.remove('show');
}

/* ===============================
   SAVE EDIT
================================ */

function saveProductEdit() {

    const formData = new FormData();

    formData.append('id', document.getElementById('editProductId').value);
    formData.append('title', document.getElementById('editTitle').value);
    formData.append('price', document.getElementById('editPrice').value);
    let sectionSelect = document.getElementById('editSection');
    let sectionValue  = sectionSelect.value;

    if (sectionValue === "__new__") {
        sectionValue = document.getElementById('newSectionInput').value.trim();
    }

    if (!sectionValue) {
        alert("Please enter section name");
        return;
    }

    formData.append('section', sectionValue);
    formData.append('stock', document.getElementById('editStock').value);
    formData.append(
        'is_top_seller',
        document.getElementById('editTopSeller').checked ? 1 : 0
    );

    const mainImage = document.getElementById('editMainImage').files[0];
    if (mainImage) {
        formData.append('main_image', mainImage);
    }

    formData.append('existing_gallery', JSON.stringify(editOldGallery));

    editNewGallery.forEach(file => {
        formData.append('gallery[]', file);
    });



    fetch('../backend/edit_product.php', {
        method: 'POST',
        body: formData
    })
        .then(res => res.json())
        .then(data => {
            if (data.success) {

                location.reload();
            } else {
                alert(data.message || 'Error updating product');
            }
        })
        .catch(err => {
            console.error(err);
            alert('Server error');
        });
}

/* ===============================
   DELETE PRODUCT
================================ */

function deleteProduct(id) {
    if (!confirm('Are you sure you want to delete this product?')) return;

    fetch('../backend/delete_product.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id })
    })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert('Product deleted');
                location.reload();
            } else {
                alert(data.message || 'Delete failed');
            }
        })
        .catch(err => {
            console.error(err);
            alert('Server error');
        });
}

/* ===============================
   ADD PRODUCT (جاهز)
================================ */
function openAddProduct() {
    document.getElementById('addProductModal').classList.add('show');
}

function closeAddProduct() {
    document.getElementById('addProductModal').classList.remove('show');
}

document.getElementById('addSection')?.addEventListener('change', function () {
    const input = document.getElementById('addNewSection');
    if (this.value === "__new__") {
        input.style.display = "block";
        input.focus();
    } else {
        input.style.display = "none";
        input.value = "";
    }
});
document.getElementById('addMainImage')?.addEventListener('change', function () {
    const preview = document.getElementById('addMainImagePreview');
    const file = this.files[0];

    if (!file) {
        preview.style.display = "none";
        return;
    }

    const reader = new FileReader();
    reader.onload = e => {
        preview.src = e.target.result;
        preview.style.display = "block";
    };
    reader.readAsDataURL(file);
});
document.getElementById('addGalleryImages')?.addEventListener('change', function () {
    const newFiles = Array.from(this.files);

    addGalleryFiles = addGalleryFiles.concat(newFiles);
    updateAddGalleryInput();
    renderAddGallery();


});function addProduct() {

    const formData = new FormData();

    formData.append('title', document.getElementById('addTitle').value);
    formData.append('price', document.getElementById('addPrice').value);

    let sectionSelect = document.getElementById('addSection');
    let sectionValue  = sectionSelect.value;

    if (sectionValue === "__new__") {
        sectionValue = document.getElementById('addNewSection').value.trim();
    }

    if (!sectionValue) {
        alert("Please enter section");
        return;
    }

    formData.append('section', sectionValue);
    formData.append('stock', document.getElementById('addStock').value);
    formData.append(
        'is_top_seller',
        document.getElementById('addTopSeller').checked ? 1 : 0
    );

    const mainImg = document.getElementById('addMainImage').files[0];
    if (mainImg) {
        formData.append('main_image', mainImg);
    }

    const galleryInput = document.getElementById('addGalleryImages');
    for (let i = 0; i < galleryInput.files.length; i++) {
        formData.append('gallery[]', galleryInput.files[i]);
    }

    fetch('../backend/add_product.php', {
        method: 'POST',
        body: formData
    })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert('Product added successfully');
                location.reload();
            } else {
                alert(data.message || 'Add failed');
            }
        })
        .catch(err => {
            console.error(err);
            alert('Server error');
        });
}
function updateEditGalleryInput() {
    const dt = new DataTransfer();
    editNewGallery.forEach(f => dt.items.add(f));
    document.getElementById('editGalleryImages').files = dt.files;
}

document.getElementById('editGalleryImages')?.addEventListener('change', function () {
    const files = Array.from(this.files);
    editNewGallery = editNewGallery.concat(files);
    updateEditGalleryInput();
    renderEditGallery();
});

