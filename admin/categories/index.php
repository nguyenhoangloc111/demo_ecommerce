<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../../index.php');
    exit;
}
include '../../config/database.php';
include '../admin_header.php';

// Xử lý thêm danh mục
$add_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
    $name = trim($_POST['name'] ?? '');
    if ($name !== '') {
        $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (:name)");
        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        if ($stmt->execute()) {
            $add_message = '<div class="alert alert-success">Category added successfully.</div>';
        } else {
            $add_message = '<div class="alert alert-danger">Failed to add category.</div>';
        }
    } else {
        $add_message = '<div class="alert alert-warning">Category name is required.</div>';
    }
}

// Lấy danh sách danh mục
$stmt = $conn->query("SELECT * FROM categories ORDER BY id DESC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="container mt-5" style="max-width:600px;">
    <h2 class="mb-4">Category Management</h2>
    <?php if (!empty($add_message)) echo $add_message; ?>
    <form method="POST" class="mb-4">
        <div class="input-group">
            <input type="text" name="name" class="form-control" placeholder="Category name" required>
            <button type="submit" name="add_category" class="btn btn-primary">Add Category</button>
        </div>
    </form>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $cat): ?>
            <tr>
                <td><?php echo $cat['id']; ?></td>
                <td><?php echo htmlspecialchars($cat['name']); ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                    <a href="delete.php?id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-danger"
                        onclick="return confirm('Delete this category?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include '../admin_footer.php'; ?>