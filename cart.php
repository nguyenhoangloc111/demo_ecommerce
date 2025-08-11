<?php 
require_once 'config/database.php';
// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    session_start();
    // Update quantity
    if (isset($_POST['update_cart_id']) && isset($_POST['update_cart_qty'])) {
        $pid = intval($_POST['update_cart_id']);
        $qty = max(1, intval($_POST['update_cart_qty']));
        if (isset($_SESSION['cart'][$pid])) {
            // Nếu sản phẩm là số nguyên (kiểu cũ), chuyển sang mảng đúng cấu trúc
            if (!is_array($_SESSION['cart'][$pid])) {
                $_SESSION['cart'][$pid] = [
                    'id' => $pid,
                    'name' => '',
                    'price' => 0,
                    'thumbnail' => '',
                    'quantity' => $qty
                ];
            } else {
                $_SESSION['cart'][$pid]['quantity'] = $qty;
            }
        }
    }
    // Remove item
    if (isset($_POST['remove_cart_id'])) {
        $pid = intval($_POST['remove_cart_id']);
        unset($_SESSION['cart'][$pid]);
    }
    header('Location: cart.php');
    exit;
}
session_start();
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$cart_products = [];
$cart_total = 0;
$cart_count = 0;
if (!empty($cart)) {
    $ids = array_keys($cart);
    if ($ids) {
        $in = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $conn->prepare("SELECT * FROM products WHERE id IN ($in)");
        $stmt->execute($ids);
        $cart_products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
include 'header.php';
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
                    <li class="breadcrumb-item"><a href="javascript:;">Shop</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Cart</li>
                </ol>
            </nav>
        </div>
    </div>
    <!--end breadcrumb-->


    <!--start product details-->
    <section class="section-padding">
        <div class="container">
            <div class="d-flex align-items-center px-3 py-2 border mb-4">
                <div class="text-start">
                    <h4 class="mb-0 h4 fw-bold">My Bag (<?php echo array_sum($cart); ?> items)</h4>
                </div>
                <div class="ms-auto">
                    <a href="index.php" class="btn btn-light btn-ecomm">Continue Shopping</a>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-12 col-xl-8">
                    <?php if (empty($cart_products)): ?>
                    <div class="alert alert-info">Your cart is empty.</div>
                    <?php else: ?>
                    <?php foreach ($cart_products as $product): 
                            $pid = $product['id'];
                            $qty = isset($cart[$pid]['quantity']) ? $cart[$pid]['quantity'] : 1;
                            $img = !empty($product['thumbnail']) && file_exists('assets/images/product-images/' . $product['thumbnail']) ? 'assets/images/product-images/' . $product['thumbnail'] : 'assets/images/no-image.png';
                            $price = $product['price'];
                            $total = $price * $qty;
                            $cart_total += $total;
                        ?>
                    <div class="card rounded-0 mb-3">
                        <div class="card-body">
                            <div class="d-flex flex-column flex-lg-row gap-3">
                                <div class="product-img">
                                    <img src="<?php echo $img; ?>" width="150"
                                        alt="<?php echo htmlspecialchars($product['name']); ?>">
                                </div>
                                <div class="flex-grow-1">
                                    <h5><?php echo htmlspecialchars($product['name']); ?></h5>
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <form method="post" class="d-flex align-items-center gap-2">
                                            <input type="hidden" name="update_cart_id" value="<?php echo $pid; ?>">
                                            <input type="number" name="update_cart_qty" value="<?php echo $qty; ?>"
                                                min="1" class="form-control w-auto" style="max-width:80px;">
                                            <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                        </form>
                                        <form method="post" class="d-inline">
                                            <input type="hidden" name="remove_cart_id" value="<?php echo $pid; ?>">
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </div>
                                    <div>Price: $<?php echo number_format($price); ?> x <?php echo $qty; ?> =
                                        <b>$<?php echo number_format($total); ?></b>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>

                </div>
                <div class="col-12 col-xl-4">
                    <div class="card rounded-0 mb-3">
                        <div class="card-body">
                            <h5 class="fw-bold mb-4">Order Summary</h5>
                            <?php 
                            $bag_total = $cart_total;
                            $discount = 0;
                            $delivery = ($bag_total > 0) ? 29000 : 0; // 29,000 VND or $29.00
                            // Example discount: 10% if bag_total > 500,000 VND
                            if ($bag_total >= 500000) {
                                $discount = round($bag_total * 0.1);
                            }
                            $total_amount = $bag_total - $discount + $delivery;
                            ?>
                            <div class="hstack align-items-center justify-content-between">
                                <p class="mb-0">Bag Total</p>
                                <p class="mb-0"><?php echo number_format($bag_total, 0); ?>₫</p>
                            </div>
                            <hr>
                            <div class="hstack align-items-center justify-content-between">
                                <p class="mb-0">Bag discount</p>
                                <p class="mb-0 text-success">- <?php echo number_format($discount, 0); ?>₫</p>
                            </div>
                            <hr>
                            <div class="hstack align-items-center justify-content-between">
                                <p class="mb-0">Delivery</p>
                                <p class="mb-0"><?php echo number_format($delivery, 0); ?>₫</p>
                            </div>
                            <hr>
                            <div class="hstack align-items-center justify-content-between fw-bold text-content">
                                <p class="mb-0">Total Amount</p>
                                <p class="mb-0"><?php echo number_format($total_amount, 0); ?>₫</p>
                            </div>
                            <div class="d-grid mt-4">
                                <button type="button" class="btn btn-dark btn-ecomm py-3 px-5">Place Order</button>
                            </div>
                        </div>
                    </div>
                    <div class="card rounded-0">
                        <div class="card-body">
                            <h5 class="fw-bold mb-4">Apply Coupon</h5>
                            <div class="input-group">
                                <input type="text" class="form-control rounded-0" placeholder="Enter coupon code">
                                <button class="btn btn-dark btn-ecomm rounded-0" type="button">Apply</button>
                            </div>
                        </div>
                    </div>
                    <div class="offcanvas-footer p-3 border-top">
                        <div class="d-grid">
                            <button type="button" class="btn btn-lg btn-dark btn-ecomm px-5 py-3">Checkout</button>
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
</div>
</div>
<!-- <div class="offcanvas-footer p-3 border-top">
    <div class="d-grid">
        <button type="button" class="btn btn-lg btn-dark btn-ecomm px-5 py-3">Checkout</button>
    </div>
</div> -->

</div>
<!--end cat-->


<!--start size modal-->
<!-- <div class="modal" id="SizeModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-0">
            <div class="modal-body">
                <div class="d-flex gap-3">
                    <div class="product-img">
                        <img src="assets/images/featured-products/01.webp" width="80" alt="">
                    </div>
                    <div class="product-info flex-grow-1">
                        <h6 class="fw-bold mb-0">AKS - Checked Straight Kurta</h6>
                        <div class="product-price d-flex align-items-center gap-2 mt-2">
                            <div class="h6 fw-bold">$458</div>
                            <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                            <div class="h6 fw-bold text-danger">(70% off)</div>
                        </div>
                    </div>
                    <div class="">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <hr>
                <div class="size-chart mt-4">
                    <h5 class="fw-bold mb-4">Select Size</h5>
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <div class="">
                            <button type="button">XS</button>
                        </div>
                        <div class="">
                            <button type="button">S</button>
                        </div>
                        <div class="">
                            <button type="button">M</button>
                        </div>
                        <div class="">
                            <button type="button">L</button>
                        </div>
                        <div class="">
                            <button type="button">XL</button>
                        </div>
                        <div class="">
                            <button type="button">XXL</button>
                        </div>
                        <div class="">
                            <button type="button">3XL</button>
                        </div>
                        <div class="">
                            <button type="button">4XL</button>
                        </div>
                        <div class="">
                            <button type="button">5XL</button>
                        </div>
                        <div class="">
                            <button type="button">6XL</button>
                        </div>
                        <div class="">
                            <button type="button">7XL</button>
                        </div>
                        <div class="">
                            <button type="button">8XL</button>
                        </div>
                    </div>
                </div>

                <div class="d-grid mt-4">
                    <button type="button" class="btn btn-dark btn-ecomm">Done</button>
                </div>

            </div>
        </div>
    </div>
</div> -->
<!--end size modal-->


<!--start qty modal-->
<div class="modal" id="QtyModal" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content rounded-0">
            <div class="modal-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="">
                        <h5 class="fw-bold mb-0">Select Quantity</h5>
                    </div>
                    <div class="">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <hr>
                <div class="size-chart">
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <div class="">
                            <button type="button">1</button>
                        </div>
                        <div class="">
                            <button type="button">2</button>
                        </div>
                        <div class="">
                            <button type="button">3</button>
                        </div>
                        <div class="">
                            <button type="button">4</button>
                        </div>
                        <div class="">
                            <button type="button">5</button>
                        </div>
                        <div class="">
                            <button type="button">6</button>
                        </div>
                        <div class="">
                            <button type="button">7</button>
                        </div>
                        <div class="">
                            <button type="button">8</button>
                        </div>
                        <div class="">
                            <button type="button">9</button>
                        </div>
                        <div class="">
                            <button type="button">10</button>
                        </div>
                        <div class="">
                            <button type="button">11</button>
                        </div>
                        <div class="">
                            <button type="button">12</button>
                        </div>
                    </div>
                </div>

                <div class="d-grid mt-4">
                    <button type="button" class="btn btn-dark btn-ecomm">Done</button>
                </div>

            </div>
        </div>
    </div>
</div>
<!--end qty modal-->



<!--Start Back To Top Button-->
<a href="javaScript:;" class="back-to-top"><i class="bi bi-arrow-up"></i></a>
<!--End Back To Top Button-->


<!-- JavaScript files -->
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/jquery.min.js"></script>
<script src="assets/plugins/slick/slick.min.js"></script>
<script src="assets/js/main.js"></script>
<script src="assets/js/loader.js"></script>


</body>

</html>