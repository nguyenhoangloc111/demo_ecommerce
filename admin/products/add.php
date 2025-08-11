<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../../index.php');
    exit;
}
include '../../config/database.php';
include '../admin_header.php';

// Lấy danh sách danh mục
$stmt = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

$add_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = trim($_POST['name'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $descriptions = trim($_POST['descriptions'] ?? '');
    $stock = intval($_POST['stock'] ?? 0);
    $category_id = intval($_POST['category_id'] ?? 0);
    $thumbnail = '';
    if (!empty($_FILES['thumbnail']['name'])) {
        $target_dir = realpath(__DIR__ . '/../../assets/images/product-images/') . DIRECTORY_SEPARATOR;
        $thumbnail = time() . '_' . basename($_FILES['thumbnail']['name']);
        move_uploaded_file($_FILES['thumbnail']['tmp_name'], $target_dir . $thumbnail);
    }
    $stmt = $conn->prepare("INSERT INTO products (name, price, descriptions, thumbnail, stock, category_id, created_at, updated_at) VALUES (:name, :price, :descriptions, :thumbnail, :stock, :category_id, NOW(), NOW())");
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':price', $price);
    $stmt->bindParam(':descriptions', $descriptions);
    $stmt->bindParam(':thumbnail', $thumbnail);
    $stmt->bindParam(':stock', $stock);
    $stmt->bindParam(':category_id', $category_id);
    if ($stmt->execute()) {
        $product_id = $conn->lastInsertId();
        // Xử lý upload nhiều ảnh
        if (!empty($_FILES['images']['name'][0])) {
            foreach ($_FILES['images']['name'] as $key => $img_name) {
                $img_file = time() . '_' . basename($img_name);
                move_uploaded_file($_FILES['images']['tmp_name'][$key], $target_dir . $img_file);
                $stmt_img = $conn->prepare("INSERT INTO product_images (image_url, product_id) VALUES (:image_url, :product_id)");
                $stmt_img->bindParam(':image_url', $img_file);
                $stmt_img->bindParam(':product_id', $product_id);
                $stmt_img->execute();
            }
        }
        $add_message = '<div class="alert alert-success">Product added successfully.</div>';
    } else {
        $add_message = '<div class="alert alert-danger">Failed to add product.</div>';
    }
}
?>
<div class="container mt-5" style="max-width:600px;">
    <h2 class="mb-4">Add Product</h2>
    <?php if (!empty($add_message)) echo $add_message; ?>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Price</label>
            <input type="number" step="0.01" name="price" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Descriptions</label>
            <textarea name="descriptions" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label>Stock</label>
            <input type="number" name="stock" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" class="form-control" required>
                <option value="">Select category</option>
                <?php foreach ($categories as $cat): ?>
                <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Thumbnail</label>
            <input type="file" name="thumbnail" class="form-control">
        </div>
        <div class="mb-3">
            <label>Product Images (multiple)</label>
            <input type="file" name="images[]" class="form-control" multiple>
        </div>
        <button type="submit" name="add_product" class="btn btn-primary">Add Product</button>
        <a href="index.php" class="btn btn-secondary">Back</a>
    </form>
</div>
<?php include '../admin_footer.php'; ?>