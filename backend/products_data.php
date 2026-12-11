<?php
require_once "db.php";

/* ======================
   Statistics
====================== */

// Total products
$totalProducts = $conn->query(
    "SELECT COUNT(*) c FROM products"
)->fetch_assoc()['c'];

// Top sellers
$topSellers = $conn->query(
    "SELECT COUNT(*) c FROM products WHERE is_top_seller = 1"
)->fetch_assoc()['c'];

// Sections count
$sectionsCount = $conn->query(
    "SELECT COUNT(DISTINCT section) c FROM products"
)->fetch_assoc()['c'];


/* ======================
   Filters
====================== */

$search  = $_GET['search']  ?? '';
$section = $_GET['section'] ?? '';
$sort    = $_GET['sort']    ?? 'newest';

$orderBy = "id DESC";
if ($sort === 'price_asc')  $orderBy = "price ASC";
if ($sort === 'price_desc') $orderBy = "price DESC";

/* ======================
   Main Query
====================== */

$sql = "SELECT * FROM products WHERE 1";

if ($search !== '') {
    $safe = $conn->real_escape_string($search);
    $sql .= " AND title LIKE '%$safe%'";
}

if ($section !== '') {
    $safeSection = $conn->real_escape_string($section);
    $sql .= " AND section = '$safeSection'";
}

$sql .= " ORDER BY $orderBy";

$productsResult = $conn->query($sql);
