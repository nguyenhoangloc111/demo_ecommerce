<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../../index.php');
    exit;
}
include '../../config/database.php';

$id = $_GET['id'] ?? '';
if ($id) {
    // Xóa ảnh phụ
    $stmt_img = $conn->prepare("SELECT image_url FROM product_images WHERE product_id = :id");
    $stmt_img->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt_img->execute();
    $images = $stmt_img->fetchAll(PDO::FETCH_ASSOC);
    foreach ($images as $img) {
        $img_path = '../../images/product-images/' . $img['image_url'];
        if (file_exists($img_path)) unlink($img_path);
    }
    $conn->prepare("DELETE FROM product_images WHERE product_id = :id")->execute([':id' => $id]);
    // Xóa thumbnail
    $stmt_thumb = $conn->prepare("SELECT thumbnail FROM products WHERE id = :id");
    $stmt_thumb->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt_thumb->execute();
    $thumb = $stmt_thumb->fetchColumn();
    if ($thumb) {
        $thumb_path = '../../images/product-images/' . $thumb;
        if (file_exists($thumb_path)) unlink($thumb_path);
    }
    $conn->prepare("DELETE FROM products WHERE id = :id")->execute([':id' => $id]);
}
header('Location: index.php');
exit;
