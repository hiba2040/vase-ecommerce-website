<?php
require_once "db.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

/* ===== Basic fields ===== */
$title         = trim($_POST['title'] ?? '');
$price         = $_POST['price'] ?? '';
$section       = trim($_POST['section'] ?? '');
$stock         = intval($_POST['stock'] ?? 0);
$is_top_seller = intval($_POST['is_top_seller'] ?? 0);

if ($title === '' || $price === '' || $section === '') {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

/* ===== Main Image ===== */
$mainImagePath = null;

if (!empty($_FILES['main_image']['name'])) {
    $folder = "../products_img/";
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $fileName = time() . "_" . basename($_FILES['main_image']['name']);
    $target   = $folder . $fileName;

    if (!move_uploaded_file($_FILES['main_image']['tmp_name'], $target)) {
        echo json_encode(['success' => false, 'message' => 'Main image upload failed']);
        exit;
    }

    // 👇 التخزين بالـ DB
    $mainImagePath = "/webproject/products_img/" . $fileName;
}


/* ===== Gallery Images ===== */
$galleryImages = [];

if (!empty($_FILES['gallery']['name'][0])) {
    foreach ($_FILES['gallery']['name'] as $i => $name) {
        if (!$name) continue;

        $fileName = time() . "_" . basename($name);
        $target   = "../products_img/" . $fileName;

        if (move_uploaded_file($_FILES['gallery']['tmp_name'][$i], $target)) {
            // 👇 التخزين بالـ DB
            $galleryImages[] = "/webproject/products_img/" . $fileName;
        }
    }
}

$galleryJson = !empty($galleryImages) ? json_encode($galleryImages) : null;


/* ===== Insert ===== */
$sql = "INSERT INTO products (title, price, section, stock, is_top_seller, main_image, gallery)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "sdsisss",
    $title,
    $price,
    $section,
    $stock,
    $is_top_seller,
    $mainImagePath,
    $galleryJson
);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Insert failed']);
}