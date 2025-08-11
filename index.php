<?php
session_start();
$login_success_message = '';
if (!empty($_SESSION['login_success'])) {
    $login_success_message = $_SESSION['login_success'];
    unset($_SESSION['login_success']);
}
include 'header.php';
?>
<?php if (!empty($login_success_message)) { ?>
<div class="alert alert-success text-center" style="margin-top:80px;z-index:999;position:relative;">
    <?php echo $login_success_message; ?>
</div>
<?php } ?>

<style>
.card-img-top {
    width: 100%;
    height: 250px;
    object-fit: cover;
    object-position: center;
    background: #f8f9fa;
    display: block;
}

.carousel-item img {
    width: 100%;
    height: 70vh;
    object-fit: cover;
}
</style>

<!--page loader-->
<!-- <div class="loader-wrapper">
    <div class="d-flex justify-content-center align-items-center position-absolute top-50 start-50 translate-middle">
        <div class="spinner-border text-dark" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>
</div> -->
<!--end loader-->

<!--end top header-->


<!--start page content-->
<div class="page-content">

    <!--start carousel-->
    <section class="slider-section">
        <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active"
                    aria-current="true"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="3"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="4"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active bg-primary">
                    <div class="row d-flex align-items-center">
                        <div class="col d-none d-lg-flex justify-content-center">
                            <div class="">
                                <h3 class="h3 fw-light text-white fw-bold">New Products</h3>
                                <h1 class="h1 text-white fw-bold">Fresh Fruits</h1>
                                <p class="text-white fw-bold"><i>Discounts up to 25%</i></p>
                                <div class=""><a class="btn btn-dark btn-ecomm" href="shop-grid.html">Shop Now</a>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <img src="assets/images/sliders/fruits-meals-foods-flashcards-proprofs-11.png"
                                class="img-fluid" alt="..." style="height: 420px;">
                        </div>
                    </div>
                </div>
                <div class="carousel-item bg-red w-100">
                    <div class="row d-flex align-items-center">
                        <div class="col d-none d-lg-flex justify-content-center">
                            <div class="">
                                <h3 class="h3 fw-light text-white fw-bold">Fresh & Seasonal</h3>
                                <h1 class="h1 text-white fw-bold">Fruit Collection</h1>
                                <p class="text-white fw-bold"><i>Limited offer up to 35% off</i></p>
                                <div class=""> <a class="btn btn-dark btn-ecomm" href="shop-grid.html">Shop Now</a>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <img src="assets/images/sliders/fresh-fruit-salad-bowl-isolated-on-transparent-background-png.webp"
                                class="img-fluid" alt="..." style="height: 420px;">
                        </div>
                    </div>
                </div>
                <div class=" carousel-item bg-purple">
                    <div class="row d-flex align-items-center">
                        <div class="col d-none d-lg-flex justify-content-center">
                            <div class="">
                                <h3 class="h3 fw-light text-white fw-bold">100% Fresh & Organic</h3>
                                <h1 class="h1 text-white fw-bold">Premium Fruit Selection</h1>
                                <p class="text-white fw-bold"><i>Enjoy up to 15% off today</i></p>
                                <div class=""><a class="btn btn-dark btn-ecomm" href="shop-grid.html">Shop
                                        Now</a>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <img src="assets/images/sliders/Mix-Fruit-PNG-Picture.png" class="img-fluid" alt="..."
                                style="height: 420px; object-fit: cover;">
                        </div>
                    </div>
                </div>
                <div class="carousel-item bg-yellow">
                    <div class="row d-flex align-items-center">
                        <div class="col d-none d-lg-flex justify-content-center">
                            <div class="">
                                <h3 class="h3 fw-light text-dark fw-bold">Seasonal Favorites</h3>
                                <h1 class="h1 text-dark fw-bold">Fresh Fruit Deals</h1>
                                <p class="text-dark fw-bold"><i>Save up to 45% this week</i></p>
                                <div class=""><a class="btn btn-dark btn-ecomm" href="shop-grid.html">Shop
                                        Now</a>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <img src="assets/images/sliders/fruit-png-heart-fruit-png-transparent-image-1230.png"
                                class="img-fluid" alt="..." style="height: 420px; object-fit: cover;">
                        </div>
                    </div>
                </div>
                <div class="carousel-item bg-green">
                    <div class="row d-flex align-items-center">
                        <div class="col d-none d-lg-flex justify-content-center">
                            <div class="">
                                <h3 class="h3 fw-light text-white fw-bold">Super Fruit Deals</h3>
                                <h1 class="h1 text-white fw-bold">Fresh & Organic Picks</h1>
                                <p class="text-white fw-bold"><i>Grab up to 24% off today</i></p>
                                <div class=""><a class="btn btn-dark btn-ecomm" href="shop-grid.html">Shop
                                        Now</a>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <img src="assets/images/sliders/Fresh-Fruits-PNG-Image.png" class="img-fluid" alt="..."
                                style="height: 420px;">
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </section>
    <!--end carousel-->


    <!--start Featured Products slider-->
    <section class="section-padding">
        <div class="container">
            <div class="text-center pb-3">
                <h3 class="mb-0 h3 fw-bold">Featured Fruits</h3>
                <p class="mb-0 text-capitalize">Handpicked fresh fruits just for you</p>
            </div>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                <?php
            include_once __DIR__ . '/config/database.php';
            $stmt = $conn->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 8");
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($products as $product):
                $product_id = $product['id'];
                $product_name = htmlspecialchars($product['name']);
                $product_price = number_format($product['price'], 2);
                $img_path = 'assets/images/product-images/' . $product['thumbnail'];
                $img_exists = !empty($product['thumbnail']) && file_exists(__DIR__ . '/' . $img_path);
            ?>
                <div class="col">
                    <div class="card h-100">
                        <div class="position-relative overflow-hidden">
                            <div
                                class="product-options d-flex align-items-center justify-content-center gap-2 position-absolute bottom-0 start-0 end-0 p-2 bg-white bg-opacity-75">
                                <a href="javascript:;" class="text-dark"><i class="bi bi-heart"></i></a>
                                <a href="javascript:;" class="text-dark"><i class="bi bi-basket3"></i></a>
                                <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#QuickViewModal"
                                    class="text-dark"><i class="bi bi-zoom-in"></i></a>
                            </div>
                            <a href="product-details.php?id=<?php echo $product_id; ?>">
                                <img src="<?php echo $img_exists ? $img_path : 'assets/images/no-image.png'; ?>"
                                    class="card-img-top" alt="<?php echo $product_name; ?>"
                                    style="height: 240px; object-fit: cover;">
                            </a>
                        </div>
                        <div class="card-body text-center">
                            <h6 class="fw-bold product-name mb-1"><?php echo $product_name; ?></h6>
                            <div class="ratings mb-2">
                                <?php for ($i = 0; $i < 5; $i++): ?>
                                <i class="bi bi-star-fill text-warning"></i>
                                <?php endfor; ?>
                            </div>
                            <p class="h6 fw-bold text-success mb-0">$<?php echo $product_price; ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!--end Featured Products slider-->


    <!--start tabular product-->
    <section class="product-tab-section section-padding bg-light">
        <div class="container">
            <div class="text-center pb-3">
                <h3 class="mb-0 h3 fw-bold">Latest Fruit Arrivals</h3>
                <p class="mb-0 text-capitalize">Explore our freshest picks, harvested and delivered with care</p>
            </div>
            <div class="row">
                <div class="col-auto mx-auto">
                    <div class="product-tab-menu table-responsive">
                        <ul class="nav nav-pills flex-nowrap" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#new-arrival"
                                    type="button">Just Picked</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" data-bs-toggle="pill" data-bs-target="#best-sellar"
                                    type="button">Deals of the Day</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" data-bs-toggle="pill" data-bs-target="#trending-product"
                                    type="button">Top Picks</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" data-bs-toggle="pill" data-bs-target="#special-offer"
                                    type="button">What's Hot</button>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <hr>
            <div class="tab-content tabular-product">
                <div class="tab-pane fade show active" id="new-arrival">
                    <?php
                    // Fetch 5 newest products
                    require_once 'config/database.php';
                    $stmt = $conn->prepare("SELECT p.*, pi.image_url FROM products p LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.image_url IS NOT NULL GROUP BY p.id ORDER BY p.created_at DESC LIMIT 5");
                    $stmt->execute();
                    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    ?>
                    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                        <?php foreach ($products as $product): ?>
                        <div class="col">
                            <div class="card">
                                <div class="position-relative overflow-hidden">
                                    <div
                                        class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                        <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                        <form method="post" style="display:inline;">
                                            <input type="hidden" name="add_to_cart_id"
                                                value="<?php echo $product['id']; ?>">
                                            <button type="submit" class="btn p-0 border-0 bg-transparent"><i
                                                    class="bi bi-basket3"></i></button>
                                        </form>
                                        <a href="javascript:;" data-bs-toggle="modal"
                                            data-bs-target="#QuickViewModal"><i class="bi bi-zoom-in"></i></a>
                                    </div>
                                    <a href="product-details.php?id=<?php echo $product['id']; ?>">
                                        <?php
                                        $imgSrc = 'assets/images/no-image.png';
                                        if (!empty($product['image_url']) && file_exists(__DIR__ . '/assets/images/product-images/' . $product['image_url'])) {
                                            $imgSrc = 'assets/images/product-images/' . $product['image_url'];
                                        } elseif (!empty($product['thumbnail']) && file_exists(__DIR__ . '/assets/images/product-images/' . $product['thumbnail'])) {
                                            $imgSrc = 'assets/images/product-images/' . $product['thumbnail'];
                                        }
                                        ?>
                                        <img src="<?php echo $imgSrc; ?>" class="card-img-top"
                                            alt="<?php echo htmlspecialchars($product['name']); ?>"
                                            style="height: 240px; object-fit: cover;">
                                    </a>
                                </div>
                                <div class="card-body">
                                    <div class="product-info text-center">
                                        <h6 class="mb-1 fw-bold product-name">
                                            <?php echo htmlspecialchars($product['name']); ?></h6>
                                        <div class="ratings mb-1 h6">
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                        </div>
                                        <p class="mb-0 h6 fw-bold product-price">
                                            $<?php echo number_format($product['price'], 0); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="tab-pane fade" id="best-sellar">
                    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                        <div class="col">
                            <div class="card">
                                <div class="position-relative overflow-hidden">
                                    <div
                                        class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                        <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                        <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                                        <a href="javascript:;" data-bs-toggle="modal"
                                            data-bs-target="#QuickViewModal"><i class="bi bi-zoom-in"></i></a>
                                    </div>
                                    <a href="product-details.php">
                                        <img src="assets/images/best-sellar/Apricot.webp" class="card-img-top" alt="..."
                                            style="height: 240px; ">
                                    </a>
                                </div>
                                <div class="card-body">
                                    <div class="product-info text-center">
                                        <h6 class="mb-1 fw-bold product-name">Apricot</h6>
                                        <div class="ratings mb-1 h6">
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                        </div>
                                        <p class="mb-0 h6 fw-bold product-price">$49</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card">
                                <div class="position-relative overflow-hidden">
                                    <div
                                        class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                        <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                        <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                                        <a href="javascript:;" data-bs-toggle="modal"
                                            data-bs-target="#QuickViewModal"><i class="bi bi-zoom-in"></i></a>
                                    </div>
                                    <a href="product-details.php">
                                        <img src="assets/images/best-sellar/Peach.jpg" class="card-img-top" alt="..."
                                            style="height: 240px">
                                    </a>
                                </div>
                                <div class=" card-body">
                                    <div class="product-info text-center">
                                        <h6 class="mb-1 fw-bold product-name">Peach</h6>
                                        <div class="ratings mb-1 h6">
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                        </div>
                                        <p class="mb-0 h6 fw-bold product-price">$49</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card">
                                <div class="position-relative overflow-hidden">
                                    <div
                                        class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                        <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                        <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                                        <a href="javascript:;" data-bs-toggle="modal"
                                            data-bs-target="#QuickViewModal"><i class="bi bi-zoom-in"></i></a>
                                    </div>
                                    <a href="product-details.php">
                                        <img src="assets/images/best-sellar/Plum.png" class="card-img-top" alt="..."
                                            style="height: 240px; ">
                                    </a>
                                </div>
                                <div class="card-body">
                                    <div class="product-info text-center">
                                        <h6 class="mb-1 fw-bold product-name">Plum</h6>
                                        <div class="ratings mb-1 h6">
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                        </div>
                                        <p class="mb-0 h6 fw-bold product-price">$49</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card">
                                <div class="ribban bg-primary">Tropical Favorite</div>
                                <div class="position-relative overflow-hidden">
                                    <div
                                        class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                        <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                        <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                                        <a href="javascript:;" data-bs-toggle="modal"
                                            data-bs-target="#QuickViewModal"><i class="bi bi-zoom-in"></i></a>
                                    </div>
                                    <a href="product-details.php">
                                        <img src="assets/images/best-sellar/Dragon_fruit.jpg" class="card-img-top"
                                            alt="..." style="height: 240px">
                                    </a>
                                </div>
                                <div class="card-body">
                                    <div class="product-info text-center">
                                        <h6 class="mb-1 fw-bold product-name">Dragon fruit</h6>
                                        <div class="ratings mb-1 h6">
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                        </div>
                                        <p class="mb-0 h6 fw-bold product-price">$49</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card">
                                <div class="position-relative overflow-hidden">
                                    <div
                                        class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                        <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                        <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                                        <a href="javascript:;" data-bs-toggle="modal"
                                            data-bs-target="#QuickViewModal"><i class="bi bi-zoom-in"></i></a>
                                    </div>
                                    <a href="product-details.php">
                                        <img src="assets/images/best-sellar/Pineapple.jpg" class="card-img-top"
                                            alt="..." style="height: 240px">
                                    </a>
                                </div>
                                <div class="card-body">
                                    <div class="product-info text-center">
                                        <h6 class="mb-1 fw-bold product-name">Pineapple</h6>
                                        <div class="ratings mb-1 h6">
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                        </div>
                                        <p class="mb-0 h6 fw-bold product-price">$49</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="trending-product">
                    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                        <div class="col">
                            <div class="card">
                                <div class="position-relative overflow-hidden">
                                    <div
                                        class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                        <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                        <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                                        <a href="javascript:;" data-bs-toggle="modal"
                                            data-bs-target="#QuickViewModal"><i class="bi bi-zoom-in"></i></a>
                                    </div>
                                    <a href="product-details.php">
                                        <img src="assets/images/trending-product/Starfruit.png" class="card-img-top"
                                            alt="..." style="height: 240px">
                                    </a>
                                </div>
                                <div class="card-body">
                                    <div class="product-info text-center">
                                        <h6 class="mb-1 fw-bold product-name">Starfruit</h6>
                                        <div class="ratings mb-1 h6">
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                        </div>
                                        <p class="mb-0 h6 fw-bold product-price">$49</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card">
                                <div class="position-relative overflow-hidden">
                                    <div
                                        class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                        <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                        <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                                        <a href="javascript:;" data-bs-toggle="modal"
                                            data-bs-target="#QuickViewModal"><i class="bi bi-zoom-in"></i></a>
                                    </div>
                                    <a href="product-details.php">
                                        <img src="assets/images/trending-product/Tomato.jpg" class="card-img-top"
                                            alt="..." style="height: 240px; ">
                                    </a>
                                </div>
                                <div class="card-body">
                                    <div class="product-info text-center">
                                        <h6 class="mb-1 fw-bold product-name">Tomato</h6>
                                        <div class="ratings mb-1 h6">
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                        </div>
                                        <p class="mb-0 h6 fw-bold product-price">$49</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card">
                                <div class="ribban bg-warning text-dark">In Season Now</div>
                                <div class="position-relative overflow-hidden">
                                    <div
                                        class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                        <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                        <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                                        <a href="javascript:;" data-bs-toggle="modal"
                                            data-bs-target="#QuickViewModal"><i class="bi bi-zoom-in"></i></a>
                                    </div>
                                    <a href="javascript:;">
                                        <img src="assets/images/trending-product/Persimmon.jpg" class="card-img-top"
                                            alt="..." style="height: 240px; ">
                                    </a>
                                </div>
                                <div class="card-body">
                                    <div class="product-info text-center">
                                        <h6 class="mb-1 fw-bold product-name">Persimmon</h6>
                                        <div class="ratings mb-1 h6">
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                        </div>
                                        <p class="mb-0 h6 fw-bold product-price">$49</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card">
                                <div class="position-relative overflow-hidden">
                                    <div
                                        class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                        <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                        <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                                        <a href="javascript:;" data-bs-toggle="modal"
                                            data-bs-target="#QuickViewModal"><i class="bi bi-zoom-in"></i></a>
                                    </div>
                                    <a href="product-details.php">
                                        <img src="assets/images/trending-product/Thaihogplum.webp" class="card-img-top"
                                            alt="..." style="height: 240px; ">
                                    </a>
                                </div>
                                <div class="card-body">
                                    <div class="product-info text-center">
                                        <h6 class="mb-1 fw-bold product-name">Thai hog plum</h6>
                                        <div class="ratings mb-1 h6">
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                        </div>
                                        <p class="mb-0 h6 fw-bold product-price">$49</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card">
                                <div class="position-relative overflow-hidden">
                                    <div
                                        class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                        <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                        <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                                        <a href="javascript:;" data-bs-toggle="modal"
                                            data-bs-target="#QuickViewModal"><i class="bi bi-zoom-in"></i></a>
                                    </div>
                                    <a href="product-details.php">
                                        <img src="assets/images/trending-product/Jackfruit.png" class="card-img-top"
                                            alt="..." style="height: 240px">
                                    </a>
                                </div>
                                <div class="card-body">
                                    <div class="product-info text-center">
                                        <h6 class="mb-1 fw-bold product-name">Jackfruit</h6>
                                        <div class="ratings mb-1 h6">
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                        </div>
                                        <p class="mb-0 h6 fw-bold product-price">$49</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="special-offer">
                    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                        <div class="col">
                            <div class="card">
                                <div class="position-relative overflow-hidden">
                                    <div
                                        class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                        <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                        <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                                        <a href="javascript:;" data-bs-toggle="modal"
                                            data-bs-target="#QuickViewModal"><i class="bi bi-zoom-in"></i></a>
                                    </div>
                                    <a href="product-details.php">
                                        <img src="assets/images/special-offer/Star_apple.jpg" class="card-img-top"
                                            alt="..." style="height: 240px;">
                                    </a>
                                </div>
                                <div class="card-body">
                                    <div class="product-info text-center">
                                        <h6 class="mb-1 fw-bold product-name">Star apple</h6>
                                        <div class="ratings mb-1 h6">
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                        </div>
                                        <p class="mb-0 h6 fw-bold product-price">$49</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card">
                                <div class="position-relative overflow-hidden">
                                    <div
                                        class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                        <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                        <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                                        <a href="javascript:;" data-bs-toggle="modal"
                                            data-bs-target="#QuickViewModal"><i class="bi bi-zoom-in"></i></a>
                                    </div>
                                    <a href="product-details.php">
                                        <img src="assets/images/special-offer/Soursop.jpg" class="card-img-top"
                                            alt="..." style="height: 240px">
                                    </a>
                                </div>
                                <div class="card-body">
                                    <div class="product-info text-center">
                                        <h6 class="mb-1 fw-bold product-name">Soursop</h6>
                                        <div class="ratings mb-1 h6">
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                        </div>
                                        <p class="mb-0 h6 fw-bold product-price">$49</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card">
                                <div class="ribban">Fruit Sale - 50% Off</div>
                                <div class="position-relative overflow-hidden">
                                    <div
                                        class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                        <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                        <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                                        <a href="javascript:;" data-bs-toggle="modal"
                                            data-bs-target="#QuickViewModal"><i class="bi bi-zoom-in"></i></a>
                                    </div>
                                    <a href="product-details.php">
                                        <img src="assets/images/special-offer/Custard_apple.jpg" class="card-img-top"
                                            alt="..." style="height: 240px">
                                    </a>
                                </div>
                                <div class="card-body">
                                    <div class="product-info text-center">
                                        <h6 class="mb-1 fw-bold product-name">Custard apple</h6>
                                        <div class="ratings mb-1 h6">
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                        </div>
                                        <p class="mb-0 h6 fw-bold product-price">$49</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card">
                                <div class="position-relative overflow-hidden">
                                    <div
                                        class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                        <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                        <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                                        <a href="javascript:;" data-bs-toggle="modal"
                                            data-bs-target="#QuickViewModal"><i class="bi bi-zoom-in"></i></a>
                                    </div>
                                    <a href="product-details.php">
                                        <img src="assets/images/special-offer/Mulberries.jpg" class="card-img-top"
                                            alt="..." style="height: 240px;">
                                    </a>
                                </div>
                                <div class="card-body">
                                    <div class="product-info text-center">
                                        <h6 class="mb-1 fw-bold product-name">Mulberry</h6>
                                        <div class="ratings mb-1 h6">
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                        </div>
                                        <p class="mb-0 h6 fw-bold product-price">$49</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card">
                                <div class="position-relative overflow-hidden">
                                    <div
                                        class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                        <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                        <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                                        <a href="javascript:;" data-bs-toggle="modal"
                                            data-bs-target="#QuickViewModal"><i class="bi bi-zoom-in"></i></a>
                                    </div>
                                    <a href="product-details.php">
                                        <img src="assets/images/special-offer/Jujube.jpg" class="card-img-top" alt="..."
                                            style="height: 240px;">
                                    </a>
                                </div>
                                <div class="card-body">
                                    <div class="product-info text-center">
                                        <h6 class="mb-1 fw-bold product-name">Jujube</h6>
                                        <div class="ratings mb-1 h6">
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                        </div>
                                        <p class="mb-0 h6 fw-bold product-price">$49</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--end tabular product-->


    <!--start features-->
    <section class="product-thumb-slider section-padding">
        <div class="container">
            <div class="text-center pb-3">
                <h3 class="mb-0 h3 fw-bold">Why Choose Us?</h3>
                <p class="mb-0 text-capitalize">Fresh fruits, fast delivery, full satisfaction</p>
            </div>
            <div class="row row-cols-1 row-cols-lg-4 g-4">
                <div class="col d-flex">
                    <div class="card depth border-0 rounded-0 border-bottom border-primary border-3 w-100">
                        <div class="card-body text-center">
                            <div class="h1 fw-bold my-2 text-primary">
                                <i class="bi bi-truck"></i>
                            </div>
                            <h5 class="fw-bold">Fast Delivery</h5>
                            <p class="mb-0">We deliver fresh fruits straight to your door in record time.</p>
                        </div>
                    </div>
                </div>
                <div class="col d-flex">
                    <div class="card depth border-0 rounded-0 border-bottom border-danger border-3 w-100">
                        <div class="card-body text-center">
                            <div class="h1 fw-bold my-2 text-danger">
                                <i class="bi bi-credit-card"></i>
                            </div>
                            <h5 class="fw-bold">Secure Payment</h5>
                            <p class="mb-0">Pay with confidence using encrypted, secure checkout systems.</p>
                        </div>
                    </div>
                </div>
                <div class="col d-flex">
                    <div class="card depth border-0 rounded-0 border-bottom border-success border-3 w-100">
                        <div class="card-body text-center">
                            <div class="h1 fw-bold my-2 text-success">
                                <i class="bi bi-minecart-loaded"></i>
                            </div>
                            <h5 class="fw-bold">Fresh Guarantee</h5>
                            <p class="mb-0">Not satisfied? We'll replace your order with no questions asked.</p>
                        </div>
                    </div>
                </div>
                <div class="col d-flex">
                    <div class="card depth border-0 rounded-0 border-bottom border-warning border-3 w-100">
                        <div class="card-body text-center">
                            <div class="h1 fw-bold my-2 text-warning">
                                <i class="bi bi-headset"></i>
                            </div>
                            <h5 class="fw-bold">24/7 Support</h5>
                            <p class="mb-0">Our support team is always here to help — anytime, anywhere.</p>
                        </div>
                    </div>
                </div>
            </div>
            <!--end row-->
        </div>
    </section>
    <!--end features-->


    <!--start special product-->
    <section class="section-padding bg-section-2">
        <div class="container">
            <div class="card border-0 rounded-0 p-3 depth">
                <div class="row align-items-center justify-content-center">
                    <div class="col-lg-6 text-center">
                        <img src="assets/images/extra-images/f448403.jpg" class="img-fluid rounded-0" alt="...">
                    </div>
                    <div class="col-lg-6">
                        <div class="card-body">
                            <h3 class="fw-bold">Fresh & Featured Fruits</h3>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item bg-transparent px-0">100% organic and freshly harvested
                                    fruits.</li>
                                <li class="list-group-item bg-transparent px-0">Directly sourced from trusted local
                                    farms.
                                </li>
                                <li class="list-group-item bg-transparent px-0">Packed and delivered with care for
                                    maximum freshness.</li>
                                <li class="list-group-item bg-transparent px-0">Seasonal picks updated weekly!</li>
                            </ul>
                            <div class="buttons mt-4 d-flex flex-column flex-lg-row gap-3">
                                <a href="javascript:;" class="btn btn-lg btn-dark btn-ecomm px-5 py-3">Buy Now</a>
                                <a href="javascript:;" class="btn btn-lg btn-outline-dark btn-ecomm px-5 py-3">View
                                    Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--start special product-->


    <!--start Brands-->
    <section class="section-padding">
        <div class="container">
            <div class="text-center pb-3">
                <h3 class="mb-0 h3 fw-bold">Shop by Fruit Brands</h3>
                <p class="mb-0 text-capitalize">Choose from trusted fruit farms and fresh suppliers</p>
            </div>
            <div class="brands">
                <div class="row row-cols-2 row-cols-lg-5 g-4">
                    <div class="col">
                        <div class="p-3 border rounded brand-box">
                            <div class="d-flex align-items-center">
                                <a href="javascript:;">
                                    <img src="assets/images/brands/Dole-Foods-Logo_Green-Leaf-with-Shadow_PMS-368-825x510.jpg"
                                        class="img-fluid" alt="" style="height: 150px; ">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="p-3 border rounded brand-box">
                            <div class="d-flex align-items-center">
                                <a href="javascript:;">
                                    <img src="assets/images/brands/Driscoll_s_Logo.jpg" class="img-fluid" alt=""
                                        style="height: 150px; ">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="p-3 border rounded brand-box">
                            <div class="d-flex align-items-center">
                                <a href="javascript:;">
                                    <img src="assets/images/brands/OIP.jfif" class="img-fluid" alt=""
                                        style="height: 150px; ">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="p-3 border rounded brand-box">
                            <div class="d-flex align-items-center">
                                <a href="javascript:;">
                                    <img src="assets/images/brands/orfarm.png" class="img-fluid" alt=""
                                        style="height: 150px; ">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="p-3 border rounded brand-box">
                            <div class="d-flex align-items-center">
                                <a href="javascript:;">
                                    <img src="assets/images/brands/Naturepride.jpg" class="img-fluid" alt=""
                                        style="height: 150px; ">
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end row-->
            </div>
        </div>
    </section>
    <!--end Brands-->


    <!--start cartegory slider-->
    <section class="cartegory-slider section-padding bg-section-2">
        <div class="container">
            <div class="text-center pb-3">
                <h3 class="mb-0 h3 fw-bold">Top Fruit Categories</h3>
                <p class="mb-0 text-capitalize">Choose your favorite fruits and enjoy the freshness</p>
            </div>
            <div class="cartegory-box">
                <a href="shop-grid-type-4.html">
                    <div class="card">
                        <div class="card-body">
                            <div class="overflow-hidden">
                                <img src="assets/images/categories/Passion_fruit.jpg" class="card-img-top rounded-0"
                                    alt="..." style="height: 150px; object-fit: cover;">
                            </div>
                            <div class="text-center">
                                <h5 class="mb-1 cartegory-name mt-3 fw-bold">Passion fruit</h5>
                                <h6 class="mb-0 product-number fw-bold">856 Products</h6>
                            </div>
                        </div>
                    </div>
                </a>
                <a href="shop-grid-type-4.html">
                    <div class="card">
                        <div class="card-body">
                            <div class="overflow-hidden">
                                <img src="assets/images/categories/Pomelo.jpg" class="card-img-top rounded-0" alt="..."
                                    style="height: 150px; object-fit: cover;">
                            </div>
                            <div class="text-center">
                                <h5 class="mb-1 cartegory-name mt-3 fw-bold">Pomelo</h5>
                                <h6 class="mb-0 product-number fw-bold">169 Products</h6>
                            </div>
                        </div>
                    </div>
                </a>
                <a href="shop-grid-type-4.html">
                    <div class="card">
                        <div class="card-body">
                            <div class="overflow-hidden">
                                <img src="assets/images/categories/Tangerine.jpg" class="card-img-top rounded-0"
                                    alt="..." style="height: 150px; object-fit: cover;">
                            </div>
                            <div class="text-center">
                                <h5 class="mb-1 cartegory-name mt-3 fw-bold">Tangerine</h5>
                                <h6 class="mb-0 product-number fw-bold">589 Products</h6>
                            </div>
                        </div>
                    </div>
                </a>
                <a href="shop-grid-type-4.html">
                    <div class="card">
                        <div class="card-body">
                            <div class="overflow-hidden">
                                <img src="assets/images/categories/Sapodilla.webp" class="card-img-top rounded-0"
                                    alt="..." style="height: 150px; object-fit: cover;">
                            </div>
                            <div class="text-center">
                                <h5 class="mb-1 cartegory-name mt-3 fw-bold">Sapodilla</h5>
                                <h6 class="mb-0 product-number fw-bold">278 Products</h6>
                            </div>
                        </div>
                    </div>
                </a>
                <a href="shop-grid-type-4.html">
                    <div class="card">
                        <div class="card-body">
                            <div class="overflow-hidden">
                                <img src="assets/images/categories/Jabuticaba.png" class="card-img-top rounded-0"
                                    alt="..." style="height: 150px; object-fit: cover;">
                            </div>
                            <div class="text-center">
                                <h5 class="mb-1 cartegory-name mt-3 fw-bold">Jabuticaba</h5>
                                <h6 class="mb-0 product-number fw-bold">985 Products</h6>
                            </div>
                        </div>
                    </div>
                </a>
                <a href="shop-grid-type-4.html">
                    <div class="card">
                        <div class="card-body">
                            <div class="overflow-hidden">
                                <img src="assets/images/categories/banana-peel.webp" class="card-img-top rounded-0"
                                    alt="..." style="height: 150px; object-fit: cover;">
                            </div>
                            <div class="text-center">
                                <h5 class="mb-1 cartegory-name mt-3 fw-bold">Banana</h5>
                                <h6 class="mb-0 product-number fw-bold">489 Products</h6>
                            </div>
                        </div>
                    </div>
                </a>

            </div>
        </div>
    </section>
    <!--end cartegory slider-->


    <!--subscribe banner-->
    <section class="product-thumb-slider subscribe-banner p-5">
        <div class="row">
            <div class="col-12 col-lg-6 mx-auto">
                <div class="text-center">
                    <h3 class="mb-0 fw-bold text-white">Stay Fresh with the Best Fruits<br></h3>
                    <p class="text-white"> Join our newsletter to get
                        exclusive offers, new arrivals, and seasonal fruit picks delivered straight to your inbox!</p>
                    <div class="mt-3">
                        <input type="text" class="form-control form-control-lg bubscribe-control rounded-0 px-5 py-3"
                            placeholder="Enter your email">
                    </div>
                    <div class="mt-3 d-grid">
                        <button type="button" class="btn btn-lg btn-ecomm bubscribe-button px-5 py-3"> Subscribe Now
                            🍓</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--subscribe banner-->


    <!--start blog-->
    <section class="section-padding">
        <div class="container">
            <div class="text-center pb-3">
                <h3 class="mb-0 fw-bold">Fresh & Juicy Updates</h3>
                <p class="mb-0 text-capitalize">Explore our freshest arrivals and fruit insights</p>
            </div>
            <div class="blog-cards">
                <div class="row row-cols-1 row-cols-lg-3 g-4">
                    <div class="col">
                        <div class="card">
                            <img src="assets/images/blog/fresh-mango-20220123.webp" class="card-img-top rounded-0"
                                alt="..." style="height: 420px; object-fit: cover;">
                            <div class="card-body">
                                <div class="d-flex align-items-center gap-4">
                                    <div class="posted-by">
                                        <p class="mb-0"><i class="bi bi-person me-2"></i>Fruit Expert</p>
                                    </div>
                                    <div class="posted-date">
                                        <p class="mb-0"><i class="bi bi-calendar me-2"></i>29 Jul, 2025</p>
                                    </div>
                                </div>
                                <h5 class="card-title fw-bold mt-3">Golden Mangoes Just Arrived!</h5>
                                <p class="mb-0">Our sweet and juicy Cat Chu mangoes are now in season. Perfect for
                                    smoothies or snacks.</p>
                                <a href="blog-read.html" class="btn btn-outline-dark btn-ecomm mt-3">Read More</a>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card">
                            <img src="assets/images/blog/Fresh-Berries-Red-Currants-Blackberries-Raspberries-and-Blueberries-1024x1024.jpg"
                                class="card-img-top rounded-0" alt="..." style="height: 420px; object-fit: cover;">
                            <div class="card-body">
                                <div class="d-flex align-items-center gap-4">
                                    <div class="posted-by">
                                        <p class="mb-0"><i class="bi bi-person me-2"></i>Nutritionist</p>
                                    </div>
                                    <div class="posted-date">
                                        <p class="mb-0"><i class="bi bi-calendar me-2"></i>26 Jul, 2025</p>
                                    </div>
                                </div>
                                <h5 class="card-title fw-bold mt-3">Why Fresh Berries Boost Your Health</h5>
                                <p class="mb-0">Blueberries, strawberries, and raspberries are full of antioxidants and
                                    flavor.</p>
                                <a href="blog-read.html" class="btn btn-outline-dark btn-ecomm mt-3">Read More</a>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card">
                            <img src="assets/images/blog/Fruits.jpg" class="card-img-top rounded-0" alt="..."
                                style="height: 420px; object-fit: cover;">
                            <div class="card-body">
                                <div class="d-flex align-items-center gap-4">
                                    <div class="posted-by">
                                        <p class="mb-0"><i class="bi bi-person me-2"></i>Farm Insider</p>
                                    </div>
                                    <div class="posted-date">
                                        <p class="mb-0"><i class="bi bi-calendar me-2"></i>23 Jul, 2025</p>
                                    </div>
                                </div>
                                <h5 class="card-title fw-bold mt-3">What Fruits Are in Season Right Now?</h5>
                                <p class="mb-0">Discover this week's freshest picks and how to store them for maximum
                                    flavor.</p>
                                <a href="blog-read.html" class="btn btn-outline-dark btn-ecomm mt-3">Read More</a>
                            </div>
                        </div>
                    </div>

                </div>
                <!--end row-->
            </div>
        </div>
    </section>
    <!--end blog-->


</div>
<!--end page content-->

<?php include 'footer.php'; ?>


<!--start cart-->
<div class="offcanvas offcanvas-end" data-bs-scroll="true" tabindex="-1" id="offcanvasRight"
    aria-labelledby="offcanvasRightLabel">
    <div class="offcanvas-header bg-section-2">
        <h5 class="mb-0 fw-bold" id="offcanvasRightLabel">8 items in the cart</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <div class="cart-list">

            <div class="d-flex align-items-center gap-3">
                <div class="bottom-product-img">
                    <a href="product-details.php">
                        <img src="assets/images/new-arrival/01.webp" width="60" alt="">
                    </a>
                </div>
                <div class="">
                    <h6 class="mb-0 fw-light mb-1">Product Name</h6>
                    <p class="mb-0"><strong>1 X $59.00</strong>
                        <?php
session_start();
$login_success_message = '';
if (!empty($_SESSION['login_success'])) {
    $login_success_message = $_SESSION['login_success'];
    unset($_SESSION['login_success']);
}

// Handle Add to Cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart_id'])) {
    $pid = intval($_POST['add_to_cart_id']);
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    if (isset($_SESSION['cart'][$pid])) {
        $_SESSION['cart'][$pid]++;
    } else {
        $_SESSION['cart'][$pid] = 1;
    }
    // Optional: Show a message or redirect
    header('Location: index.php');
    exit;
}

include 'header.php';
?>
                        <a href="product-details.php">
                            <img src="assets/images/new-arrival/02.webp" width="60" alt="">
                        </a>
                </div>
                <div class="">
                    <h6 class="mb-0 fw-light mb-1">Product Name</h6>
                    <p class="mb-0"><strong>1 X $59.00</strong>
                    </p>
                </div>
                <div class="ms-auto fs-5">
                    <a href="javascript:" class="link-dark"><i class="bi bi-trash"></i></a>
                </div>
            </div>
            <hr>
            <div class="d-flex align-items-center gap-3">
                <div class="bottom-product-img">
                    <a href="product-details.php">
                        <img src="assets/images/new-arrival/03.webp" width="60" alt="">
                    </a>
                </div>
                <div class="">
                    <h6 class="mb-0 fw-light mb-1">Product Name</h6>
                    <p class="mb-0"><strong>1 X $59.00</strong>
                    </p>
                </div>
                <div class="ms-auto fs-5">
                    <a href="javascript:" class="link-dark"><i class="bi bi-trash"></i></a>
                </div>
            </div>
            <hr>
            <div class="d-flex align-items-center gap-3">
                <div class="bottom-product-img">
                    <a href="product-details.php">
                        <img src="assets/images/new-arrival/04.webp" width="60" alt="">
                    </a>
                </div>
                <div class="">
                    <h6 class="mb-0 fw-light mb-1">Product Name</h6>
                    <p class="mb-0"><strong>1 X $59.00</strong>
                    </p>
                </div>
                <div class="ms-auto fs-5">
                    <a href="javascript:" class="link-dark"><i class="bi bi-trash"></i></a>
                </div>
            </div>
            <hr>
            <div class="d-flex align-items-center gap-3">
                <div class="bottom-product-img">
                    <a href="product-details.php">
                        <img src="assets/images/new-arrival/05.webp" width="60" alt="">
                    </a>
                </div>
                <div class="">
                    <h6 class="mb-0 fw-light mb-1">Product Name</h6>
                    <p class="mb-0"><strong>1 X $59.00</strong>
                    </p>
                </div>
                <div class="ms-auto fs-5">
                    <a href="javascript:" class="link-dark"><i class="bi bi-trash"></i></a>
                </div>
            </div>
            <hr>
            <div class="d-flex align-items-center gap-3">
                <div class="bottom-product-img">
                    <a href="product-details.php">
                        <img src="assets/images/new-arrival/06.webp" width="60" alt="">
                    </a>
                </div>
                <div class="">
                    <h6 class="mb-0 fw-light mb-1">Product Name</h6>
                    <p class="mb-0"><strong>1 X $59.00</strong>
                    </p>
                </div>
                <div class="ms-auto fs-5">
                    <a href="javascript:" class="link-dark"><i class="bi bi-trash"></i></a>
                </div>
            </div>
            <hr>
            <div class="d-flex align-items-center gap-3">
                <div class="bottom-product-img">
                    <a href="product-details.php">
                        <img src="assets/images/new-arrival/07.webp" width="60" alt="">
                    </a>
                </div>
                <div class="">
                    <h6 class="mb-0 fw-light mb-1">Product Name</h6>
                    <p class="mb-0"><strong>1 X $59.00</strong>
                    </p>
                </div>
                <div class="ms-auto fs-5">
                    <a href="javascript:" class="link-dark"><i class="bi bi-trash"></i></a>
                </div>
            </div>
            <hr>
            <div class="d-flex align-items-center gap-3">
                <div class="bottom-product-img">
                    <a href="product-details.php">
                        <img src="assets/images/new-arrival/08.webp" width="60" alt="">
                    </a>
                </div>
                <div class="">
                    <h6 class="mb-0 fw-light mb-1">Product Name</h6>
                    <p class="mb-0"><strong>1 X $59.00</strong>
                    </p>
                </div>
                <div class="ms-auto fs-5">
                    <a href="javascript:" class="link-dark"><i class="bi bi-trash"></i></a>
                </div>
            </div>
            <hr>
            <div class="d-flex align-items-center gap-3">
                <div class="bottom-product-img">
                    <a href="product-details.php">
                        <img src="assets/images/new-arrival/09.webp" width="60" alt="">
                    </a>
                </div>
                <div class="">
                    <h6 class="mb-0 fw-light mb-1">Product Name</h6>
                    <p class="mb-0"><strong>1 X $59.00</strong>
                    </p>
                </div>
                <div class="ms-auto fs-5">
                    <a href="javascript:" class="link-dark"><i class="bi bi-trash"></i></a>
                </div>
            </div>
            <hr>
            <div class="d-flex align-items-center gap-3">
                <div class="bottom-product-img">
                    <a href="product-details.php">
                        <img src="assets/images/new-arrival/10.webp" width="60" alt="">
                    </a>
                </div>
                <div class="">
                    <h6 class="mb-0 fw-light mb-1">Product Name</h6>
                    <p class="mb-0"><strong>1 X $59.00</strong>
                    </p>
                </div>
                <div class="ms-auto fs-5">
                    <a href="javascript:" class="link-dark"><i class="bi bi-trash"></i></a>
                </div>
            </div>
        </div>
    </div>
    <div class="offcanvas-footer p-3 border-top">
        <div class="d-grid">
            <button type="button" class="btn btn-lg btn-dark btn-ecomm px-5 py-3">Checkout</button>
        </div>
    </div>

</div>
<!--end cat-->


<!--start quick view-->

<!-- Modal -->
<div class="modal fade" id="QuickViewModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-0">

            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12 col-xl-6">

                        <div class="wrap-modal-slider">

                            <div class="slider-for">
                                <div>
                                    <img src="assets/images/product-images/strawberry1.jpg" alt="" class="img-fluid"
                                        style="height: 300px; ">
                                </div>
                                <div>
                                    <img src="assets/images/product-images/avocado-2115922_640.jpg" alt=""
                                        class="img-fluid" style="height: 300px; object-fit: cover;">
                                </div>
                                <div>
                                    <img src="assets/images/product-images/kiwi-in-a-bowl-on-a-table.jpg" alt=""
                                        class="img-fluid" style="height: 300px; object-fit: cover;">
                                </div>
                                <div>
                                    <img src="assets/images/product-images/mangosteen-fruit-2.jpg" alt=""
                                        class="img-fluid" style="height: 300px; object-fit: cover;">
                                </div>

                            </div>

                            <div class="slider-nav mt-3">
                                <div>
                                    <img src="assets/images/product-images/strawberry1.jpg" alt="" class="img-fluid"
                                        style="height: 150px; width: 100px; object-fit: cover;">
                                </div>
                                <div>
                                    <img src="assets/images/product-images/avocado-2115922_640.jpg" alt=""
                                        class="img-fluid" style="height: 150px; object-fit: cover;">
                                </div>
                                <div>
                                    <img src="assets/images/product-images/kiwi-in-a-bowl-on-a-table.jpg" alt=""
                                        class="img-fluid" style="height: 150px; object-fit: cover;">
                                </div>
                                <div>
                                    <img src="assets/images/product-images/mangosteen-fruit-2.jpg" alt=""
                                        class="img-fluid" style="height: 150px; object-fit: cover;">
                                </div>
                            </div>

                        </div>

                    </div>
                    <div class="col-12 col-xl-6">
                        <div class="product-info">
                            <h4 class="product-title fw-bold mb-1">Fresh Premium Fruits</h4>
                            <p class="mb-0">A delicious selection of fresh, juicy, and handpicked fruits — perfect for a
                                healthy snack, juice, or gift basket.</p>
                            <div class="product-rating">
                                <div class="hstack gap-2 border p-1 mt-3 width-content">
                                    <div><span class="rating-number">4.9</span><i
                                            class="bi bi-star-fill ms-1 text-success"></i></div>
                                    <div class="vr"></div>
                                    <div>215 Reviews</div>
                                </div>
                            </div>
                            <hr>
                            <div class="product-price d-flex align-items-center gap-3">
                                <div class="h4 fw-bold">$5.80 / kg</div>
                                <div class="h5 fw-light text-muted text-decoration-line-through">$9.00</div>
                                <div class="h4 fw-bold text-danger">(35% off)</div>
                            </div>
                            <p class="fw-bold mb-0 mt-1 text-success">inclusive of all taxes</p>

                            <!-- <div class="more-colors mt-3">
                                <h6 class="fw-bold mb-3">Also Available In</h6>
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <div class="color-box bg-danger" title="Red"></div>
                                    <div class="color-box bg-success" title="Green"></div>
                                    <div class="color-box bg-warning" title="Yellow"></div>
                                    <div class="color-box bg-purple" title="Purple"></div>
                                    <div class="color-box bg-light" title="White"></div>
                                </div>
                            </div> -->

                            <div class="size-chart mt-3">
                                <h6 class="fw-bold mb-3">Select Quantity</h6>
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <div><button type="button" class="rounded-0">250g</button></div>
                                    <div><button type="button" class="rounded-0">500g</button></div>
                                    <div><button type="button" class="rounded-0">1kg</button></div>
                                    <div><button type="button" class="rounded-0">2kg</button></div>
                                    <div><button type="button" class="rounded-0">5kg</button></div>
                                </div>
                            </div>

                            <div class="cart-buttons mt-3">
                                <div class="buttons d-flex flex-column gap-3 mt-4">
                                    <a href="javascript:;" class="btn btn-lg btn-dark btn-ecomm px-5 py-3 flex-grow-1">
                                        <i class="bi bi-basket2 me-2"></i>Add to Cart
                                    </a>
                                    <a href="javascript:;" class="btn btn-lg btn-outline-dark btn-ecomm px-5 py-3">
                                        <i class="bi bi-suit-heart me-2"></i>Add to Wishlist
                                    </a>
                                </div>
                            </div>
                            <hr class="my-3">
                            <div class="product-share">
                                <h6 class="fw-bold mb-3">Share This Fruit</h6>
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <div><button type="button" class="btn-social bg-twitter"><i
                                                class="bi bi-twitter"></i></button></div>
                                    <div><button type="button" class="btn-social bg-facebook"><i
                                                class="bi bi-facebook"></i></button></div>
                                    <div><button type="button" class="btn-social bg-linkden"><i
                                                class="bi bi-linkedin"></i></button></div>
                                    <div><button type="button" class="btn-social bg-youtube"><i
                                                class="bi bi-youtube"></i></button></div>
                                    <div><button type="button" class="btn-social bg-pinterest"><i
                                                class="bi bi-pinterest"></i></button></div>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>
        <!--end row-->
    </div>

</div>
</div>
</div>
<!--end quick view-->


<!--Start Back To Top Button-->
<a href="javaScript:;" class="back-to-top"><i class="bi bi-arrow-up"></i></a>
<!--End Back To Top Button-->


<!-- JavaScript files -->
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/jquery.min.js"></script>
<script src="assets/plugins/slick/slick.min.js"></script>
<script src="assets/js/main.js"></script>
<script src="assets/js/index.js"></script>
<script src="assets/js/loader.js"></script>

</body>

</html>