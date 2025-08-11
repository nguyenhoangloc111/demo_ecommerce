<?php
include 'header.php';
include 'config/database.php';

$register_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register_submit'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role = trim($_POST['role'] ?? 'user');
    $address = trim($_POST['address'] ?? '');

    if ($name === '' || $email === '' || $phone === '' || $password === '') {
        $register_message = '<div class="alert alert-danger">Please fill all required fields.</div>';
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        if ($stmt->fetch(PDO::FETCH_ASSOC)) {
            $register_message = '<div class="alert alert-warning">Email already registered.</div>';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password, role, address) VALUES (:name, :email, :phone, :password, :role, :address)");
            $stmt->bindParam(':name', $name, PDO::PARAM_STR);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
            $stmt->bindParam(':password', $hashed_password, PDO::PARAM_STR);
            $stmt->bindParam(':role', $role, PDO::PARAM_STR);
            $stmt->bindParam(':address', $address, PDO::PARAM_STR);
            if ($stmt->execute()) {
                $register_message = '<div class="alert alert-success">Registration successful! <a href="authentication-login.php">Login now</a>.</div>';
            } else {
                $register_message = '<div class="alert alert-danger">Registration failed. Please try again.</div>';
            }
        }
    }

}
?>
<!--end top header-->


<!--start page content-->
<div class="page-content">


    <!--start breadcrumb-->
    <div class="py-4 border-bottom">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
                    <li class="breadcrumb-item"><a href="javascript:;">Authentication</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Register</li>
                </ol>
            </nav>
        </div>
    </div>
    <!--end breadcrumb-->


    <!--start product details-->
    <section class="section-padding">
        <div class="container">

            <div class="row">
                <div class="col-12 col-lg-6 col-xl-5 col-xxl-5 mx-auto">
                    <div class="card rounded-0">
                        <div class="card-body p-4">
                            <h4 class="mb-0 fw-bold text-center">Registration</h4>
                            <hr>

                            <form method="POST" action="">
                                <?php if (!empty($register_message)) echo $register_message; ?>
                                <div class="row g-4">
                                    <div class="col-12">
                                        <label for="exampleName" class="form-label">Name</label>
                                        <input type="text" class="form-control rounded-0" id="exampleName" name="name"
                                            required>
                                    </div>
                                    <div class="col-12">
                                        <label for="exampleMobile" class="form-label">Mobile</label>
                                        <input type="text" class="form-control rounded-0" id="exampleMobile"
                                            name="phone" required>
                                    </div>
                                    <div class="col-12">
                                        <label for="exampleEmail" class="form-label">Email ID</label>
                                        <input type="email" class="form-control rounded-0" id="exampleEmail"
                                            name="email" required>
                                    </div>
                                    <div class="col-12">
                                        <label for="examplePassword" class="form-label">Password</label>
                                        <input type="password" class="form-control rounded-0" id="examplePassword"
                                            name="password" required>
                                    </div>
                                    <div class="col-12">
                                        <label for="exampleAddress" class="form-label">Address</label>
                                        <input type="text" class="form-control rounded-0" id="exampleAddress"
                                            name="address">
                                    </div>
                                    <input type="hidden" name="role" value="user">
                                    <div class="col-12">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value=""
                                                id="flexCheckDefault">
                                            <label class="form-check-label" for="flexCheckDefault">
                                                I agree to Terms and Conditions
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <hr class="my-0">
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" name="register_submit"
                                            class="btn btn-dark rounded-0 btn-ecomm w-100">Sign Up</button>
                                    </div>
                                    <div class="col-12 text-center">
                                        <p class="mb-0 rounded-0 w-100">Already have an account? <a href="javascript:;"
                                                class="text-danger">Sign In</a></p>
                                    </div>
                                </div>
                                <!---end row-->
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!--end row-->

        </div>
    </section>
    <!--start product details-->


</div>
<!--end page content-->

<?php include 'footer.php'; ?>