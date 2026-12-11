<?php
require_once "../backend/products_data.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vase | Products</title>
    <link rel="stylesheet" href="products.css">
    <link rel="stylesheet" href="manager-dashboard.css">
</head>
<body>
<aside class="sidebar" id="sidebar">
    <a class="active" href="manager-dashboard.php">📊 Dashboard</a>
    <a href="users.php">👤 Users</a>
    <a href="#">🛍 Products</a>
    <a href="orders.php">📦 Orders</a>
</aside>

<header class="navbar" id = "head">
    <!-- يسار فقط -->
    <div class="nav-left">
        <div class="menu-icon" onclick="toggleSidebar()">☰</div>
        <span class="logo">Vase</span>

    </div>

    <!-- النص فاضي أو للروابط -->
    <nav class="nav-center">
        <a class="active" href="manager-dashboard.php">Dashboard</a>
        <a href="users.php">Users</a>
        <a href="#">Products</a>
        <a href="orders.php">Orders</a>
    </nav>

    <!-- يمين -->
    <a href="../backend/logout.php" class="logout">Logout</a>
</header>



<section class="vase-section">
    <div class="letters-container">

        <div class="letter-card" style="background-image:url('images/8.jpg');">
            <span class="outline-letter">V</span>
        </div>

        <div class="letter-card" style="background-image:url('images/10.jpg');">
            <span class="outline-letter">A</span>
        </div>

        <div class="letter-card" style="background-image:url('images/12.jpg');">
            <span class="outline-letter">S</span>
        </div>

        <div class="letter-card" style="background-image:url('images/WhatsApp Image 2025-12-01 at 19.44.55_d4609590.jpg');">
            <span class="outline-letter">E</span>
        </div>

    </div>
</section>
<div class="users-header">
    <h1 class="page-title">Manage Products</h1>


</div>

<p class="subtitle center-subtitle">
    Create, edit, and manage all products
</p>


<div class="cards-wrapper">
    <div class="cards">
        <div class="stat-card">
            <div class="stat-icon blue">👥</div>
            <div class="stat-header">
                <p>Total Products</p>
                <h2><?= $totalProducts?></h2>
            </div>

        </div>

        <div class="stat-card">
            <div class="stat-icon green">👤</div>
            <div class="stat-header">
                <p> Top Sellers</p>
                <h2><?= $topSellers ?></h2>

            </div>

        </div>

        <div class="stat-card">
            <div class="stat-icon purple">🛡</div>
            <div class="stat-header" id = "addProduct">
                <p>Sections</p>
                <h2><?= $sectionsCount ?></h2>
            </div>


        </div>
    </div>
</div>
</div>
<div class="add-product-wrapper" id = "addProduct">
    <button class="add-product-btn" onclick="openAddProduct()">
        <span class="plus">+</span>
        <span>Add Product</span>
    </button>

</div>

<form class="users-filters" method="GET" action="products.php#users-section " id="users-section">

    <!-- Search -->
    <div class="search-box">
        <span class="search-icon">🔍</span>
        <input type="text" name="search"
               placeholder="Search by product title..."
               value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
    </div>
    <select name="section">
        <option value="">All Sections</option>

        <?php
        $sections = $conn->query("SELECT DISTINCT section FROM products ORDER BY section");
        while ($s = $sections->fetch_assoc()):
            $selected = ($_GET['section'] ?? '') === $s['section'] ? 'selected' : '';
            ?>
            <option value="<?= htmlspecialchars($s['section']) ?>" <?= $selected ?>>
                <?= htmlspecialchars(ucfirst($s['section'])) ?>
            </option>
        <?php endwhile; ?>
    </select>


    <select name="sort">
        <option value="newest">Newest</option>
        <option value="price_asc">Price ↑</option>
        <option value="price_desc">Price ↓</option>
    </select>



    <button type="submit" class="filter-btn">Apply</button>
    <a href="products.php#users-section" class="clear-btn">Clear</a>


</form>



<div class="table-card" >
    <table class="users-table">
        <thead>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Title</th>
            <th>Price</th>
            <th>Section</th>
            <th>Stock</th>
            <th>Top</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php while ($p = $productsResult->fetch_assoc()): ?>
            <tr>
                <td><?= $p['id'] ?></td>

                <td>
                    <img src="<?= htmlspecialchars($p['main_image']) ?>"
                         class="table-img"
                         alt="<?= htmlspecialchars($p['title']) ?>">
                </td>


                <td><?= htmlspecialchars($p['title']) ?></td>

                <td><?= number_format($p['price'], 2) ?> ₪</td>

                <td>
                    <span class="badge"><?= ucfirst($p['section']) ?></span>
                </td>

                <!-- ✅ Stock -->
                <td>
                    <?php if ((int)$p['stock'] === 0): ?>
                        <span class="out-stock">Out of stock</span>
                    <?php else: ?>
                        <span class="in-stock"><?= $p['stock'] ?></span>
                    <?php endif; ?>
                </td>

                <td>
                    <?= $p['is_top_seller'] ? '⭐' : '-' ?>
                </td>

                <td>
                    <button class="table-btn edit"
                            onclick="openEditProduct(this)"
                            data-product='<?= htmlspecialchars(json_encode($p), ENT_QUOTES, "UTF-8") ?>'>
                        Edit
                    </button>




                    <button class="table-btn delete"
                            onclick="deleteProduct(<?= $p['id'] ?>)">
                        Delete
                    </button>
                </td>

            </tr>
        <?php endwhile; ?>
        </tbody>

    </table>
</div>
<div id="editProductModal" class="modal">
    <div class="modal-content">
        <h3>Edit Product</h3>

        <input type="hidden" id="editProductId">
        <div class="form-grid">
            <div>
                <label>Title</label>
                <input type="text" id="editTitle">
            </div>

            <div>
                <label>Price</label>
                <input type="number" id="editPrice" step="0.01">
            </div>
            <div>
                <label>Section</label>
                <select id="editSection" onchange="handleSectionChange(this)">
                    <option value="">All Sections</option>

                    <?php
                    $sections = $conn->query("SELECT DISTINCT section FROM products ORDER BY section");
                    while ($s = $sections->fetch_assoc()):
                        $selected = ($_GET['section'] ?? '') === $s['section'] ? 'selected' : '';
                        ?>
                        <option value="<?= htmlspecialchars($s['section']) ?>" <?= $selected ?>>
                            <?= htmlspecialchars(ucfirst($s['section'])) ?>
                        </option>
                    <?php endwhile; ?>
                    <option value="__new__">+ Add new section</option>
                </select>


                <input type="text"
                       id="newSectionInput"
                       placeholder="Enter new section"
                       style="display:none; margin-top:8px;">
            </div>


            <div>
                <label>Stock</label>
                <input type="number" id="editStock">
            </div>
        </div>

        <div class="top-seller-box">
            <label class="switch">
                <input type="checkbox" id="editTopSeller">
                <span class="slider"></span>
            </label>
            <span class="top-seller-text">Top Seller</span>
        </div>
        <div class="image-block">
            <p class="center-title">Main Image</p>

            <img id="mainImagePreview" class="image-preview center-img">

            <input type="file" id="editMainImage" class="center-file" accept="image/*">
        </div>

        <div class="gallery-block">
            <p class="center-title">Gallery Images</p>

            <div id="galleryPreview" class="gallery-preview center-gallery"></div>

            <input type="file"
                   id="editGalleryImages"
                   class="center-file"
                   accept="image/*"
                   multiple>
        </div>



        <div class="modal-actions">
            <button class="primary-btn" onclick="saveProductEdit()">Save</button>
            <button class="clear-btn" onclick="closeEditProduct()">Cancel</button>
        </div>
    </div>
</div>
<div id="addProductModal" class="modal">
    <div class="modal-content">
        <h3>Add Product</h3>

        <div class="form-grid">
            <div>
                <label>Title</label>
                <input type="text" id="addTitle">
            </div>

            <div>
                <label>Price</label>
                <input type="number" id="addPrice" step="0.01">
            </div>

            <div>
                <label>Section</label>
                <select id="addSection" onchange="handleSectionChange(this)">
                    <option value="">All Sections</option>

                    <?php
                    $sections = $conn->query("SELECT DISTINCT section FROM products ORDER BY section");
                    while ($s = $sections->fetch_assoc()):
                        $selected = ($_GET['section'] ?? '') === $s['section'] ? 'selected' : '';
                        ?>
                        <option value="<?= htmlspecialchars($s['section']) ?>" <?= $selected ?>>
                            <?= htmlspecialchars(ucfirst($s['section'])) ?>
                        </option>
                    <?php endwhile; ?>
                    <option value="__new__">+ Add new section</option>
                </select>


                <input type="text"
                       id="addNewSection"
                       placeholder="New section"
                       style="display:none; margin-top:8px;">
            </div>

            <div>
                <label>Stock</label>
                <input type="number" id="addStock">
            </div>
        </div>

        <div class="top-seller-box">
            <label class="switch">
                <input type="checkbox" id="addTopSeller">
                <span class="slider"></span>
            </label>
            <span class="top-seller-text">Top Seller</span>
        </div>

        <div class="image-block">
            <p class="center-title">Main Image</p>
            <img id="addMainImagePreview" class="image-preview center-img" style="display:none;">
            <input type="file" id="addMainImage" accept="image/*">
        </div>

        <div class="gallery-block">
            <p class="center-title">Gallery Images</p>
            <div id="addGalleryPreview" class="gallery-preview center-gallery"></div>
            <input type="file" id="addGalleryImages" accept="image/*" multiple>
        </div>


        <div class="modal-actions">
            <button class="primary-btn" onclick="addProduct()">Add</button>
            <button class="clear-btn" onclick="closeAddProduct()">Cancel</button>
        </div>
    </div>
</div>

<script src="manager-dashboard.js"></script>
<script src="products.js"></script>
</body>
</html>









