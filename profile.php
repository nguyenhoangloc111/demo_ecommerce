<?php
session_start();
include 'header.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header('Location: authentication-login.php');
    exit;
}

include 'config/database.php';

// Handle update info
$update_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    $stmt = $conn->prepare("UPDATE users SET name = :name, phone = :phone, address = :address WHERE id = :id");
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
    $stmt->bindParam(':address', $address, PDO::PARAM_STR);
    $stmt->bindParam(':id', $_SESSION['user_id'], PDO::PARAM_INT);

    if ($stmt->execute()) {
        $update_message = '<div class="alert alert-success">Profile updated successfully.</div>';
        $_SESSION['user_name'] = $name; // Update name in header
    } else {
        $update_message = '<div class="alert alert-danger">Profile update failed.</div>';
    }
}

// Get latest user info
$stmt = $conn->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
$stmt->bindParam(':id', $_SESSION['user_id'], PDO::PARAM_INT);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<div class="container" style="max-width:500px;margin-top:100px;">
    <div class="card shadow">
        <div class="card-body">
            <h3 class="mb-4 text-center">Profile Information</h3>
            <?php if (!empty($update_message)) echo $update_message; ?>
            <?php if ($user): ?>
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control"
                        value="<?php echo htmlspecialchars($user['name']); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>"
                        disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone" class="form-control"
                        value="<?php echo htmlspecialchars($user['phone']); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <input type="text" name="address" class="form-control"
                        value="<?php echo htmlspecialchars($user['address']); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['role']); ?>"
                        disabled>
                </div>
                <button type="submit" name="update_profile" class="btn btn-primary w-100">Edit & Save
                    Information</button>
            </form>
            <a href="authentication-logout.php" class="btn btn-danger mt-3 w-100">Logout</a>
            <?php else: ?>
            <div class="alert alert-danger">User not found.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>