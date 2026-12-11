<?php
require_once "db.php";

$id = $_POST['id'];

$title = $_POST['title'];
$price = $_POST['price'];
$section = $_POST['section'];
$stock = $_POST['stock'];
$isTop = $_POST['is_top_seller'];

$uploadDir = "../products_img/";
$gallery = [];

/* جلب الصور القديمة */
$res = $conn->query("SELECT main_image, gallery FROM products WHERE id=$id");
$row = $res->fetch_assoc();
$gallery = json_decode($row['gallery'], true) ?? [];

/* حذف صور من gallery */
$removed = json_decode($_POST['removed_gallery'] ?? "[]", true);
$gallery = array_values(array_diff($gallery, $removed));

/* رفع main image */
if (!empty($_FILES['main_image']['name'])) {
    $name = time() . "_" . $_FILES['main_image']['name'];
    move_uploaded_file($_FILES['main_image']['tmp_name'], $uploadDir . $name);
    $mainImagePath = "products_img/" . $name;
} else {
    $mainImagePath = $row['main_image'];
}

/* رفع صور gallery الجديدة */
if (!empty($_FILES['gallery_images'])) {
    foreach ($_FILES['gallery_images']['name'] as $i => $img) {
        $name = time() . "_" . $img;
        move_uploaded_file(
            $_FILES['gallery_images']['tmp_name'][$i],
            $uploadDir . $name
        );
        $gallery[] = "products_img/" . $name;
    }
}

/* تحديث */
$stmt = $conn->prepare("
    UPDATE products SET
        title=?,
        price=?,
        section=?,
        stock=?,
        is_top_seller=?,
        main_image=?,
        gallery=?
    WHERE id=?
");

$galleryJson = json_encode($gallery);

$stmt->bind_param(
    "sdsiissi",
    $title, $price, $section, $stock, $isTop,
    $mainImagePath, $galleryJson, $id
);

$stmt->execute();

echo json_encode(["success" => true]);
