<?php
require_once "db.php"; // اتصال قاعدة البيانات

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$id            = intval($_POST['id']);
$title         = $_POST['title'];
$price         = $_POST['price'];
$section       = $_POST['section'];
$stock         = intval($_POST['stock']);
$is_top_seller = intval($_POST['is_top_seller']);

$mainImagePath = null;

if (!empty($_FILES['main_image']['name'])) {

    // مسار فعلي على السيرفر
    $folder = "../products_img/";

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $fileName = time() . "_" . basename($_FILES['main_image']['name']);
    $target   = $folder . $fileName;

    if (move_uploaded_file($_FILES['main_image']['tmp_name'], $target)) {
        // 👇 هذا اللي ينخزن بالـ DB (ثابت)
        $mainImagePath = "/webproject/products_img/" . $fileName;
    }
}

/* ================= GALLERY (MERGE OLD + NEW) ================= */

// الصور القديمة اللي ضلت
$existingGallery = [];

if (!empty($_POST['existing_gallery'])) {
    $existingGallery = json_decode($_POST['existing_gallery'], true);
    if (!is_array($existingGallery)) {
        $existingGallery = [];
    }
}

// الصور الجديدة
$newGalleryImages = [];
if (!empty($_FILES['gallery']['name'][0])) {
    foreach ($_FILES['gallery']['name'] as $i => $name) {
        if (!$name) continue;

        $fileName = time() . "_" . basename($name);
        $target   = "../products_img/" . $fileName;

        if (move_uploaded_file($_FILES['gallery']['tmp_name'][$i], $target)) {
            $newGalleryImages[] = "/webproject/products_img/" . $fileName;
        }
    }
}


// دمج القديم + الجديد
$finalGallery = array_merge($existingGallery, $newGalleryImages);

// تحويله لـ JSON (أو null)
$galleryJson = !empty($finalGallery) ? json_encode($finalGallery) : null;

// ================= UPDATE QUERY =================
$sql = "UPDATE products SET 
            title = ?, 
            price = ?, 
            section = ?, 
            stock = ?, 
            is_top_seller = ?";

$params = [$title, $price, $section, $stock, $is_top_seller];
$types  = "sdsii";

if ($mainImagePath) {
    $sql .= ", main_image = ?";
    $params[] = $mainImagePath;
    $types   .= "s";
}

if ($galleryJson) {
    $sql .= ", gallery = ?";
    $params[] = $galleryJson;
    $types   .= "s";
}

$sql .= " WHERE id = ?";
$params[] = $id;
$types   .= "i";

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Update failed']);
}