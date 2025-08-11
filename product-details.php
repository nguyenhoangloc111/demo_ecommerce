<?php 
include 'header.php'; 
require_once 'config/database.php';

$product = null;
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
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
                    <li class="breadcrumb-item"><a href="javascript:;">Shop</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Page Details</li>
                </ol>
            </nav>
        </div>
    </div>
    <!--end breadcrumb-->



    <!--start product details-->
    <section class="py-4">
        <div class="container">
            <div class="row g-4">
                <div class="col-12 col-xl-7">
                    <div class="product-images">
                        <div class="product-zoom-images">
                            <div class="row row-cols-1 g-3">
                                <div class="col">
                                    <div class="img-thumb-container overflow-hidden position-relative">
                                        <?php 
                                        $imgFile = 'assets/images/product-images/' . ($product['thumbnail'] ?? '');
                                        if (!empty($product['thumbnail'])) {
                                            echo '<img src="' . htmlspecialchars($imgFile) . '" class="img-fluid" alt="">';
                                        } else {
                                            echo '<img src="assets/images/product-images/no-image.png" class="img-fluid" alt="No image">';
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-xl-5">
                    <div class="product-info">
                        <h4 class="product-title fw-bold mb-1">
                            <?php echo htmlspecialchars($product['name'] ?? 'No products found'); ?></h4>
                        <p class="mb-0"><?php echo htmlspecialchars($product['description'] ?? ''); ?></p>
                        <div class="product-rating">
                            <div class="hstack gap-2 border p-1 mt-3 width-content">
                                <div><span class="rating-number">4.8</span><i
                                        class="bi bi-star-fill ms-1 text-warning"></i></div>
                                <div class="vr"></div>
                                <div>162 Ratings</div>
                            </div>
                        </div>
                        <hr>
                        <div class="product-price d-flex align-items-center gap-3">
                            <div class="h4 fw-bold">$<?php echo htmlspecialchars($product['price'] ?? '0'); ?></div>
                        </div>
                        <p class="fw-bold mb-0 mt-1 text-success">inclusive of all taxes</p>
                        <div class="quantity-selector mt-4">
                            <h6 class="fw-bold mb-3">Select Quantity</h6>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <div><button type="button">1</button></div>
                                <div><button type="button">2</button></div>
                                <div><button type="button">3</button></div>
                                <div><button type="button">4</button></div>
                                <div><button type="button">5</button></div>
                                <div><button type="button">6</button></div>
                                <div><button type="button">...</button></div>
                            </div>
                        </div>
                        <div class="cart-buttons mt-3">
                            <form method="post" class="buttons d-flex flex-column flex-lg-row gap-3 mt-4">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="product_name"
                                    value="<?php echo htmlspecialchars($product['name']); ?>">
                                <input type="hidden" name="product_price" value="<?php echo $product['price']; ?>">
                                <input type="hidden" name="product_thumbnail"
                                    value="<?php echo htmlspecialchars($product['thumbnail']); ?>">
                                <input type="number" name="quantity" value="1" min="1" class="form-control w-auto me-2"
                                    style="max-width:80px;">
                                <button type="submit" name="add_to_cart"
                                    class="btn btn-lg btn-dark btn-ecomm px-5 py-3 col-lg-6"><i
                                        class="bi bi-basket2 me-2"></i>Add to Bag</button>
                                <a href="javascript:;" class="btn btn-lg btn-outline-dark btn-ecomm px-5 py-3"><i
                                        class="bi bi-suit-heart me-2"></i>Wishlist</a>
                            </form>
                        </div>

                        <?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    session_start();
    $pid = intval($_POST['product_id']);
    $name = $_POST['product_name'];
    $price = floatval($_POST['product_price']);
    $thumbnail = $_POST['product_thumbnail'];
    $qty = max(1, intval($_POST['quantity']));
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if (isset($_SESSION['cart'][$pid])) {
        $_SESSION['cart'][$pid]['quantity'] += $qty;
    } else {
        $_SESSION['cart'][$pid] = [
            'id' => $pid,
            'name' => $name,
            'price' => $price,
            'thumbnail' => $thumbnail,
            'quantity' => $qty
        ];
    }
    echo '<script>window.location.href="cart.php";</script>';
    exit;
}
?>
                        <hr class="my-3">
                        <div class="product-info">
                            <h6 class="fw-bold mb-3">Product Details</h6>
                            <p class="mb-1"><?php echo htmlspecialchars($product['description'] ?? ''); ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <!--end row-->
        </div>
    </section>


    <!--start product details-->
    <section class="section-padding">
        <div class="container">
            <div class="separator pb-3">
                <div class="line"></div>
                <h3 class="mb-0 h3 fw-bold">Related Fruits</h3>
                <div class="line"></div>
            </div>
            <div class="similar-products">
                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 row-cols-xxl-5 g-4">
                    <div class="col">
                        <a href="javascript:;">
                            <div class="card rounded-0">
                                <img src="assets/images/best-sellar/Apricot.webp" alt="" class="card-img-top rounded-0"
                                    style="height: 200px; object-fit: cover;">
                                <div class="card-body border-top">
                                    <h5 class="mb-0 fw-bold product-short-title">Apricot</h5>
                                    <p class="mb-0 product-short-name">Fresh Apricot and juicy apricots, rich in fiber
                                        and
                                        vitamins.</p>
                                    <div class="product-price d-flex align-items-center gap-3 mt-2">
                                        <div class="h6 fw-bold">$458</div>
                                        <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                                        <div class="h6 fw-bold text-danger">(70% off)</div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col">
                        <a href="javascript:;">
                            <div class="card rounded-0">
                                <img src="assets/images/new-arrival/Longan.jpg" alt="" class="card-img-top rounded-0"
                                    style="height: 200px; object-fit: cover;">
                                <div class=" card-body border-top">
                                    <h5 class="mb-0 fw-bold product-short-title">Longan</h5>
                                    <p class="mb-0 product-short-name">Sweet and fragrant longans, great for dessert or
                                        snack.</p>
                                    <div class="product-price d-flex align-items-center gap-3 mt-2">
                                        <div class="h6 fw-bold">$458</div>
                                        <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                                        <div class="h6 fw-bold text-danger">(70% off)</div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col">
                        <a href="javascript:;">
                            <div class="card rounded-0">
                                <img src="assets/images/best-sellar/Dragon_fruit.jpg" alt=""
                                    class="card-img-top rounded-0" style="height: 200px; object-fit: cover;">
                                <div class="card-body border-top">
                                    <h5 class="mb-0 fw-bold product-short-title">Dragon Fruit</h5>
                                    <p class="mb-0 product-short-name">Exotic dragon fruits packed with antioxidants and
                                        nutrients.</p>
                                    <div class="product-price d-flex align-items-center gap-3 mt-2">
                                        <div class="h6 fw-bold">$458</div>
                                        <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                                        <div class="h6 fw-bold text-danger">(70% off)</div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col">
                        <a href="javascript:;">
                            <div class="card rounded-0">
                                <img src="assets/images/new-arrival/Raspberry.jpg" alt="" class="card-img-top rounded-0"
                                    style="height: 200px; object-fit: cover;">
                                <div class="card-body border-top">
                                    <h5 class="mb-0 fw-bold product-short-title">Raspberry</h5>
                                    <p class="mb-0 product-short-name">Tart and flavorful raspberries perfect for
                                        smoothies and salads.</p>

                                    <div class="product-price d-flex align-items-center gap-3 mt-2">
                                        <div class="h6 fw-bold">$458</div>
                                        <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                                        <div class="h6 fw-bold text-danger">(70% off)</div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col">
                        <a href="javascript:;">
                            <div class="card rounded-0">
                                <img src="assets/images/new-arrival/Blueberry.jpeg" alt=""
                                    class="card-img-top rounded-0" style="height: 200px; object-fit: cover;">
                                <div class="card-body border-top">
                                    <h5 class="mb-0 fw-bold product-short-title">Blueberry</h5>
                                    <p class="mb-0 product-short-name">Handpicked blueberries, rich in antioxidants and
                                        vitamin C.</p>

                                    <div class="product-price d-flex align-items-center gap-3 mt-2">
                                        <div class="h6 fw-bold">$458</div>
                                        <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                                        <div class="h6 fw-bold text-danger">(70% off)</div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col">
                        <a href="javascript:;">
                            <div class="card rounded-0">
                                <img src="assets/images/trending-product/Jackfruit.png" alt=""
                                    class="card-img-top rounded-0" style="height: 200px; object-fit: cover;">
                                <div class="card-body border-top">
                                    <h5 class="mb-0 fw-bold product-short-title">Jackfruit</h5>
                                    <p class="mb-0 product-short-name">Large, tropical jackfruits with a sweet and
                                        fruity flavor.</p>
                                    <div class="product-price d-flex align-items-center gap-3 mt-2">
                                        <div class="h6 fw-bold">$458</div>
                                        <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                                        <div class="h6 fw-bold text-danger">(70% off)</div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col">
                        <a href="javascript:;">
                            <div class="card rounded-0">
                                <img src="assets/images/trending-product/Starfruit.png" alt=""
                                    class="card-img-top rounded-0" style="height: 200px; object-fit: cover;">
                                <div class="card-body border-top">
                                    <h5 class="mb-0 fw-bold product-short-title">Starfruit</h5>
                                    <p class="mb-0 product-short-name">Crisp and tangy starfruits perfect for snacking
                                        or juicing.</p>
                                    <div class="product-price d-flex align-items-center gap-3 mt-2">
                                        <div class="h6 fw-bold">$458</div>
                                        <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                                        <div class="h6 fw-bold text-danger">(70% off)</div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col">
                        <a href="javascript:;">
                            <div class="card rounded-0">
                                <img src="assets/images/trending-product/Tomato.jpg" alt=""
                                    class="card-img-top rounded-0" style="height: 200px; ">
                                <div class="card-body border-top">
                                    <h5 class="mb-0 fw-bold product-short-title">Tomato</h5>
                                    <p class="mb-0 product-short-name">Fresh organic tomatoes, ideal for cooking and
                                        salads.</p>
                                    <div class="product-price d-flex align-items-center gap-3 mt-2">
                                        <div class="h6 fw-bold">$458</div>
                                        <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                                        <div class="h6 fw-bold text-danger">(70% off)</div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col">
                        <a href="javascript:;">
                            <div class="card rounded-0">
                                <img src="assets/images/trending-product/Persimmon.jpg" alt=""
                                    class="card-img-top rounded-0" style="height: 200px; object-fit: cover;">
                                <div class="card-body border-top">
                                    <h5 class="mb-0 fw-bold product-short-title">Persimmon</h5>
                                    <p class="mb-0 product-short-name">Sweet and smooth persimmons, rich in fiber and
                                        antioxidants.</p>

                                    <div class="product-price d-flex align-items-center gap-3 mt-2">
                                        <div class="h6 fw-bold">$458</div>
                                        <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                                        <div class="h6 fw-bold text-danger">(70% off)</div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col">
                        <a href="javascript:;">
                            <div class="card rounded-0">
                                <img src="assets/images/trending-product/Thaihogplum.webp" alt=""
                                    class="card-img-top rounded-0" style="height: 200px; object-fit: cover;">
                                <div class="card-body border-top">
                                    <h5 class="mb-0 fw-bold product-short-title">Thai Hog Plum</h5>
                                    <p class="mb-0 product-short-name">Tangy and crunchy Thai hog plums with a tropical
                                        zest.</p>
                                    <div class="product-price d-flex align-items-center gap-3 mt-2">
                                        <div class="h6 fw-bold">$458</div>
                                        <div class="h6 fw-light text-muted text-decoration-line-through">$2089</div>
                                        <div class="h6 fw-bold text-danger">(70% off)</div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>


                </div>
                <!--end row-->
            </div>
        </div>
    </section>
    <!--end product details-->


</div>
<!--end page content-->


<?php include 'footer.php'; ?>