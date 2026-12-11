<?php
session_start();
require_once "../backend/users_data.php";

$isAdmin = (($_SESSION['manager_role'] ?? '') === 'admin');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vase | Users</title>
    <link rel="stylesheet" href="users.css">
    <link rel="stylesheet" href="manager-dashboard.css">
</head>
<body>
<aside class="sidebar" id="sidebar">
    <a class="active" href="manager-dashboard.php">📊 Dashboard</a>
    <a href="#">👤 Users</a>
    <a href="products.php">🛍 Products</a>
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
        <a href="#">Users</a>
        <a href="products.php">Products</a>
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
    <h1 class="page-title">Manage Users</h1>


</div>

<p class="subtitle center-subtitle">
    Create, edit, and manage all users in the system
</p>


<div class="cards-wrapper">
<div class="cards">
    <div class="stat-card">
        <div class="stat-icon blue">👥</div>
        <div class="stat-header">
            <p>Customers</p>
            <h2><?= $totalCustomers ?></h2>
        </div>

    </div>

    <div class="stat-card">
        <div class="stat-icon green">👤</div>
        <div class="stat-header">
            <p>New Users (7 days)</p>
            <h2><?= $newUsers ?></h2>

        </div>

    </div>

    <div class="stat-card">
        <div class="stat-icon purple">🛡</div>
        <div class="stat-header">
            <p>Managers</p>
            <h2><?= $totalManagers ?></h2>
        </div>


    </div>
</div>
</div>
</div>
<form class="users-filters" method="GET" action="users.php#users-section" id = "users-section">

    <!-- Search -->
    <div class="search-box">
        <span class="search-icon">🔍</span>
        <input type="text" name="search"
               placeholder="Search by username or email..."
               value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
    </div>
    <select name="sort">
        <option value="">Sort By</option>
        <option value="newest" <?= ($_GET['sort'] ?? '') === 'newest' ? 'selected' : '' ?>>Newest</option>
        <option value="oldest" <?= ($_GET['sort'] ?? '') === 'oldest' ? 'selected' : '' ?>>Oldest</option>
        <option value="username_asc" <?= ($_GET['sort'] ?? '') === 'username_asc' ? 'selected' : '' ?>>Username A–Z</option>
        <option value="username_desc" <?= ($_GET['sort'] ?? '') === 'username_desc' ? 'selected' : '' ?>>Username Z–A</option>
    </select>



    <button type="submit" class="filter-btn">Apply</button>
    <a href="users.php#users-section" class="clear-btn">Clear</a>


</form>



<div class="table-card">
    <table class="users-table">
        <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Joined</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        </thead>


        <tbody>
        <?php while ($user = $usersResult->fetch_assoc()): ?>
            <tr>
                <td><?= $user['id'] ?></td>

                <td><?= htmlspecialchars($user['display_name']) ?></td>



                <td><?= htmlspecialchars($user['email']) ?></td>

                <td>
        <span class="badge <?= $user['role'] ?>">
            <?= ucfirst($user['role']) ?>
        </span>
                </td>

                <td><?= date("M d, Y", strtotime($user['created_at'])) ?></td>

                <?php
                $isApproved = $user['is_approved'] ?? 0;
                $userRole   = $user['role']; // customer / manager / admin
                ?>

                <td>
                    <?php if ($userRole === 'customer'): ?>

                        <span class="muted">Customer account</span>

                    <?php elseif ($_SESSION['manager_role'] === 'admin'): ?>

                        <?php if ($isApproved == 0): ?>
                            <button class="table-btn edit"
                                    onclick="approveUser(<?= $user['id'] ?>)">
                                Approve
                            </button>

                            <button class="table-btn delete"
                                    onclick="rejectUser(<?= $user['id'] ?>)">
                                Reject
                            </button>
                        <?php else: ?>
                            <span class="muted">Approved</span>
                        <?php endif; ?>

                    <?php else: ?>

                        <span class="muted">No permission</span>

                    <?php endif; ?>
                </td>



                <td>
                    <?php if ($_SESSION['manager_role'] === 'admin'): ?>
                        <button class="table-btn edit"
                                onclick="openEditModal(
                                <?= $user['id'] ?>,
                                        '<?= $user['role'] ?>',
                                        '<?= htmlspecialchars($user['display_name'], ENT_QUOTES) ?>',
                                        '<?= htmlspecialchars($user['email'], ENT_QUOTES) ?>'
                                        )">
                            Edit
                        </button>


                        <button class="table-btn reset"
                                onclick="openResetModal(<?= $user['id'] ?>, '<?= $user['role'] ?>')">
                            Reset
                        </button>

                        <button class="table-btn delete"
                                onclick="deleteUser(<?= $user['id'] ?>, '<?= $user['role'] ?>')">
                            Delete
                        </button>
                    <?php else: ?>
                        <span class="muted">No permission</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>

    </table>
</div>
<div id="editModal" class="modal-overlay">
    <div class="modal-card">
        <h2>Edit User</h2>

        <input type="hidden" id="editUserId">

        <div class="form-group">
            <label>Username</label>
            <input type="text" id="editUsername">
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" id="editEmail">
        </div>

        <div class="modal-actions">
            <!-- ⚠️ نفس الـ IDs القديمة -->
            <button id="saveEdit" class="btn-save">Save</button>
            <button id="closeEdit" class="btn-cancel">Cancel</button>
        </div>
    </div>
</div>

<div id="resetModal" class="modal-overlay">
    <div class="modal-card">
        <h2>Reset Password</h2>

        <input type="hidden" id="resetUserId">

        <div class="form-group">
            <label>New Password</label>
            <input type="password" id="newPassword">
        </div>

        <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" id="confirmPassword">
        </div>

        <div class="modal-actions">
            <button id="saveReset" class="btn-save">Reset</button>
            <button id="closeReset" class="btn-cancel">Cancel</button>
        </div>
    </div>
</div>

<script src="users.js"></script>
<script src="manager-dashboard.js"></script>
<script>
    // حفظ مكان السكرول
    window.addEventListener("beforeunload", () => {
        localStorage.setItem("scrollPos", window.scrollY);
    });

    // إرجاعه بعد الريلود
    window.addEventListener("load", () => {
        const scrollPos = localStorage.getItem("scrollPos");
        if (scrollPos) {
            window.scrollTo(0, scrollPos);
        }
    });
</script>

</body>
</html>
