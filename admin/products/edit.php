<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../../index.php');
    exit;
}
include '../../config/database.php';
include '../admin_header.php';

$id = $_GET['id'] ?? '';
if (!$id) {
    echo '<div class="alert alert-danger">Invalid product ID.</div>';
    include '../admin_footer.php';
    exit;
}

// Lấy thông tin sản phẩm
$stmt = $conn->prepare("SELECT * FROM products WHERE id = :id");
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$product = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$product) {
    echo '<div class="alert alert-danger">Product not found.</div>';
    include '../admin_footer.php';
    exit;
}
// Lấy danh sách danh mục
$stmt = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
// Lấy ảnh phụ
$stmt_img = $conn->prepare("SELECT * FROM product_images WHERE product_id = :id");
$stmt_img->bindParam(':id', $id, PDO::PARAM_INT);
$stmt_img->execute();
$product_images = $stmt_img->fetchAll(PDO::FETCH_ASSOC);

$edit_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_product'])) {
    $name = trim($_POST['name'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $descriptions = trim($_POST['descriptions'] ?? '');
    $stock = intval($_POST['stock'] ?? 0);
    $category_id = intval($_POST['category_id'] ?? 0);
    $thumbnail = $product['thumbnail'];
    if (!empty($_FILES['thumbnail']['name'])) {
        $target_dir = '../../images/product-images/';
        $new_thumb = time() . '_' . basename($_FILES['thumbnail']['name']);
        move_uploaded_file($_FILES['thumbnail']['tmp_name'], $target_dir . $new_thumb);
        // Xóa thumbnail cũ
        if ($thumbnail && file_exists($target_dir . $thumbnail)) unlink($target_dir . $thumbnail);
        $thumbnail = $new_thumb;
    }
    $stmt = $conn->prepare("UPDATE products SET name = :name, price = :price, descriptions = :descriptions, thumbnail = :thumbnail, stock = :stock, category_id = :category_id, updated_at = NOW() WHERE id = :id");
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':price', $price);
    $stmt->bindParam(':descriptions', $descriptions);
    $stmt->bindParam(':thumbnail', $thumbnail);
    $stmt->bindParam(':stock', $stock);
    $stmt->bindParam(':category_id', $category_id);
    $stmt->bindParam(':id', $id);
    if ($stmt->execute()) {
        // Xử lý upload thêm ảnh phụ
        if (!empty($_FILES['images']['name'][0])) {
            foreach ($_FILES['images']['name'] as $key => $img_name) {
                $img_file = time() . '_' . basename($img_name);
                move_uploaded_file($_FILES['images']['tmp_name'][$key], $target_dir . $img_file);
                $stmt_img = $conn->prepare("INSERT INTO product_images (image_url, product_id) VALUES (:image_url, :product_id)");
                $stmt_img->bindParam(':image_url', $img_file);
                $stmt_img->bindParam(':product_id', $id);
                $stmt_img->execute();
            }
        }
        $edit_message = '<div class="alert alert-success">Product updated successfully.</div>';
        // Refresh product data
        $product['name'] = $name;
        $product['price'] = $price;
        $product['descriptions'] = $descriptions;
        $product['stock'] = $stock;
        $product['category_id'] = $category_id;
        $product['thumbnail'] = $thumbnail;
        // Refresh product images
        $stmt_img = $conn->prepare("SELECT * FROM product_images WHERE product_id = :id");
        $stmt_img->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt_img->execute();
        $product_images = $stmt_img->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $edit_message = '<div class="alert alert-danger">Failed to update product.</div>';
    }
}
// Xóa ảnh phụ
if (isset($_GET['delimg'])) {
    $img_id = intval($_GET['delimg']);
    $stmt_img = $conn->prepare("SELECT image_url FROM product_images WHERE id = :img_id AND product_id = :id");
    $stmt_img->bindParam(':img_id', $img_id, PDO::PARAM_INT);
    $stmt_img->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt_img->execute();
    $img = $stmt_img->fetch(PDO::FETCH_ASSOC);
    if ($img) {
        $img_path = '../../images/product-images/' . $img['image_url'];
        if (file_exists($img_path)) unlink($img_path);
        $conn->prepare("DELETE FROM product_images WHERE id = :img_id")->execute([':img_id' => $img_id]);
        header('Location: edit.php?id=' . $id);
        exit;
    }
}
?>
<div class="container mt-5" style="max-width:600px;">
    <h2 class="mb-4">Edit Product</h2>
    <?php if (!empty($edit_message)) echo $edit_message; ?>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control"
                value="<?php echo htmlspecialchars($product['name']); ?>" required>
        </div>
        <div class="mb-3">
            <label>Price</label>
            <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $product['price']; ?>"
                required>
        </div>
        <div class="mb-3">
            <label>Descriptions</label>
            <textarea name="descriptions"
                class="form-control"><?php echo htmlspecialchars($product['descriptions']); ?></textarea>
        </div>
        <div class="mb-3">
            <label>Stock</label>
            <input type="number" name="stock" class="form-control" value="<?php echo $product['stock']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" class="form-control" required>
                <option value="">Select category</option>
                <?php foreach ($categories as $cat): ?>
                <option value="<?php echo $cat['id']; ?>"
                    <?php if ($product['category_id'] == $cat['id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($cat['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Thumbnail</label>
            <?php if ($product['thumbnail']): ?><img
                src="../../images/product-images/<?php echo $product['thumbnail']; ?>" width="50"><br><?php endif; ?>
            <input type="file" name="thumbnail" class="form-control">
        </div>
        <div class="mb-3">
            <label>Product Images (multiple)</label>
            <input type="file" name="images[]" class="form-control" multiple>
            <div class="mt-2">
                <?php foreach ($product_images as $img): ?>
                <div style="display:inline-block;position:relative;margin-right:10px;">
                    <img src="../../images/product-images/<?php echo $img['image_url']; ?>" width="50">
                    <a href="edit.php?id=<?php echo $id; ?>&delimg=<?php echo $img['id']; ?>"
                        onclick="return confirm('Delete this image?')"
                        style="position:absolute;top:0;right:0;color:red;font-weight:bold;">&times;</a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <button type="submit" name="update_product" class="btn btn-primary">Update Product</button>
        <a href="index.php" class="btn btn-secondary">Back</a>
    </form>
</div>
<?php include '../admin_footer.php'; ?>