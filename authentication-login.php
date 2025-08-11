<?php
session_start();
include 'config/database.php';

$login_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_submit'])) {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $login_message = '<div class="alert alert-danger">Please enter email and password.</div>';
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            if ($user['role'] === 'admin') {
                header('Location: admin');
                exit;
            } elseif ($user['role'] === 'user') {
                header('Location: index.php');
                exit;
            } else {
                $login_message = '<div class="alert alert-warning">Role not allowed to login.';
            }
        } else {
            $login_message = '<div class="alert alert-danger">Invalid email or password.</div>';
        }
    }
}


include 'header.php';
?>


<!--start page content-->
<div class="page-content">
    <div class="py-4 border-bottom">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
                    <li class="breadcrumb-item"><a href="javascript:;">Authentication</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Login</li>
                </ol>
            </nav>
        </div>
    </div>
    <!--end breadcrumb-->

    <section class="section-padding">
        <div class="container">
            <div class="row">
                <div class="col-12 col-lg-6 col-xl-5 col-xxl-4 mx-auto">
                    <div class="card rounded-0">
                        <div class="card-body p-4">
                            <h4 class="mb-0 fw-bold text-center">User Login</h4>
                            <hr>
                            <form method="POST" action="">
                                <?php if (!empty($login_message)) echo $login_message; ?>
                                <div class="row g-4">
                                    <div class="col-12">
                                        <label for="exampleEmail" class="form-label">Email</label>
                                        <input type="email" class="form-control rounded-0" id="exampleEmail"
                                            name="email" required>
                                    </div>
                                    <div class="col-12">
                                        <label for="examplePassword" class="form-label">Password</label>
                                        <input type="password" class="form-control rounded-0" id="examplePassword"
                                            name="password" required>
                                    </div>
                                    <div class="col-12">
                                        <a href="javascript:;" class="text-content btn bg-light rounded-0 w-100"><i
                                                class="bi bi-lock me-2"></i>Forgot Password</a>
                                    </div>
                                    <div class="col-12">
                                        <hr class="my-0">
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" name="login_submit"
                                            class="btn btn-dark rounded-0 btn-ecomm w-100">Login</button>
                                    </div>
                                    <div class="col-12 text-center">
                                        <p class="mb-0 rounded-0 w-100">Don't have an account? <a
                                                href="authentication-register.php" class="text-danger">Sign Up</a></p>
                                    </div>
                                </div>
                                <!---end row-->
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php include 'footer.php'; ?>