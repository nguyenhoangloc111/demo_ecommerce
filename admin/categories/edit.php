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
    echo '<div class="alert alert-danger">Invalid category ID.</div>';
    include '../admin_footer.php';
    exit;
}

// Lấy thông tin danh mục
$stmt = $conn->prepare("SELECT * FROM categories WHERE id = :id");
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$category = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$category) {
    echo '<div class="alert alert-danger">Category not found.</div>';
    include '../admin_footer.php';
    exit;
}

$edit_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_category'])) {
    $name = trim($_POST['name'] ?? '');
    if ($name !== '') {
        $stmt = $conn->prepare("UPDATE categories SET name = :name WHERE id = :id");
        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        if ($stmt->execute()) {
            $edit_message = '<div class="alert alert-success">Category updated successfully.</div>';
            $category['name'] = $name;
        } else {
            $edit_message = '<div class="alert alert-danger">Failed to update category.</div>';
        }
    } else {
        $edit_message = '<div class="alert alert-warning">Category name is required.</div>';
    }
}
?>
<div class="container mt-5" style="max-width:600px;">
    <h2 class="mb-4">Edit Category</h2>
    <?php if (!empty($edit_message)) echo $edit_message; ?>
    <form method="POST">
        <div class="input-group mb-3">
            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($category['name']); ?>" required>
            <button type="submit" name="update_category" class="btn btn-primary">Update</button>
        </div>
    </form>
    <a href="index.php" class="btn btn-secondary">Back to Category List</a>
</div>
<?php include '../admin_footer.php'; ?>
