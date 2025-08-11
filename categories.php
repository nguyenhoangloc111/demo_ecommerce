<?php include 'header.php'; ?>

<!--start page content-->
<div class="page-content">


    <!--start breadcrumb-->
    <div class="py-4 border-bottom">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
                    <li class="breadcrumb-item"><a href="javascript:;">Shop</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Shop With Grid</li>
                </ol>
            </nav>
        </div>
    </div>
    <!--end breadcrumb-->


    <!--start product grid-->
    <section class="py-4">
        <h5 class="mb-0 fw-bold d-none">Product Grid</h5>
        <div class="container">
            <div class="btn btn-dark btn-ecomm d-xl-none position-fixed top-50 start-0 translate-middle-y"
                data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbarFilter"><span><i
                        class="bi bi-funnel me-1"></i> Filters</span></div>
            <div class="row">
                <div class="col-12 col-xl-3 filter-column">
                    <nav class="navbar navbar-expand-xl flex-wrap p-0">
                        <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbarFilter"
                            aria-labelledby="offcanvasNavbarFilterLabel">
                            <div class="offcanvas-header">
                                <h5 class="offcanvas-title mb-0 fw-bold text-uppercase" id="offcanvasNavbarFilterLabel">
                                    Filters</h5>
                                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                                    aria-label="Close"></button>
                            </div>
                            <div class="offcanvas-body">
                                <div class="filter-sidebar">
                                    <div class="card rounded-0">
                                        <div class="card-header d-none d-xl-block bg-transparent">
                                            <h5 class="mb-0 fw-bold">Filters</h5>
                                        </div>
                                        <div class="card-body">
                                            <h6 class="p-1 fw-bold bg-light">Fruit Categories</h6>
                                            <div class="categories">
                                                <div class="categories-wrapper height-1 p-1">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="chekCate1">
                                                        <label class="form-check-label" for="chekCate1">
                                                            <span>Citrus Fruits</span><span
                                                                class="product-number">(240)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="chekCate2">
                                                        <label class="form-check-label" for="chekCate2">
                                                            <span>Tropical Fruits</span><span
                                                                class="product-number">(186)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="chekCate3">
                                                        <label class="form-check-label" for="chekCate3">
                                                            <span>Berry Fruits</span><span
                                                                class="product-number">(98)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="chekCate4">
                                                        <label class="form-check-label" for="chekCate4">
                                                            <span>Melons</span><span class="product-number">(75)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="chekCate5">
                                                        <label class="form-check-label" for="chekCate5">
                                                            <span>Stone Fruits</span><span
                                                                class="product-number">(130)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="chekCate6">
                                                        <label class="form-check-label" for="chekCate6">
                                                            <span>Imported Fruits</span><span
                                                                class="product-number">(112)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="chekCate7">
                                                        <label class="form-check-label" for="chekCate7">
                                                            <span>Organic Fruits</span><span
                                                                class="product-number">(154)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="chekCate8">
                                                        <label class="form-check-label" for="chekCate8">
                                                            <span>Seasonal Picks</span><span
                                                                class="product-number">(209)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="chekCate9">
                                                        <label class="form-check-label" for="chekCate9">
                                                            <span>Juicing Fruits</span><span
                                                                class="product-number">(132)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="chekCate10">
                                                        <label class="form-check-label" for="chekCate10">
                                                            <span>Dried Fruits</span><span
                                                                class="product-number">(97)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="chekCate11">
                                                        <label class="form-check-label" for="chekCate11">
                                                            <span>Fruit Combos</span><span
                                                                class="product-number">(115)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="chekCate12">
                                                        <label class="form-check-label" for="chekCate12">
                                                            <span>Exotic Fruits</span><span
                                                                class="product-number">(89)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="chekCate13">
                                                        <label class="form-check-label" for="chekCate13">
                                                            <span>Freshly Picked</span><span
                                                                class="product-number">(173)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="chekCate14">
                                                        <label class="form-check-label" for="chekCate14">
                                                            <span>Local Specials</span><span
                                                                class="product-number">(121)</span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>

                                            <hr>
                                            <div class="brands">
                                                <h6 class="p-1 fw-bold bg-light">Farms</h6>
                                                <div class="brands-wrapper height-1 p-1">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="chekBrand1">
                                                        <label class="form-check-label" for="chekBrand1">
                                                            <span>Green Valley Farm</span><span
                                                                class="product-number">(1548)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="chekBrand2">
                                                        <label class="form-check-label" for="chekBrand2">
                                                            <span>FreshHarvest Co.</span><span
                                                                class="product-number">(478)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="chekBrand3">
                                                        <label class="form-check-label" for="chekBrand3">
                                                            <span>Sunrise Orchards</span><span
                                                                class="product-number">(689)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="chekBrand4">
                                                        <label class="form-check-label" for="chekBrand4">
                                                            <span>Sweet Land Farm</span><span
                                                                class="product-number">(987)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="chekBrand5">
                                                        <label class="form-check-label" for="chekBrand5">
                                                            <span>Tropical Fresh Garden</span><span
                                                                class="product-number">(358)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="chekBrand6">
                                                        <label class="form-check-label" for="chekBrand6">
                                                            <span>Organic Farmhouse</span><span
                                                                class="product-number">(5682)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="chekBrand7">
                                                        <label class="form-check-label" for="chekBrand7">
                                                            <span>Fruitful Fields</span><span
                                                                class="product-number">(5712)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="chekBrand8">
                                                        <label class="form-check-label" for="chekBrand8">
                                                            <span>Highland Fruit Farm</span><span
                                                                class="product-number">(657)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="chekBrand9">
                                                        <label class="form-check-label" for="chekBrand9">
                                                            <span>Exotic Orchard</span><span
                                                                class="product-number">(984)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="chekBrand10">
                                                        <label class="form-check-label" for="chekBrand10">
                                                            <span>FreshRoots Farm</span><span
                                                                class="product-number">(524)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="chekBrand11">
                                                        <label class="form-check-label" for="chekBrand11">
                                                            <span>Lâm Đồng Harvest</span><span
                                                                class="product-number">(168)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value=""
                                                            id="chekBrand12">
                                                        <label class="form-check-label" for="chekBrand12">
                                                            <span>Mekong Delta Farm</span><span
                                                                class="product-number">(279)</span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>

                                            <hr>
                                            <div class="Price">
                                                <h6 class="p-1 fw-bold bg-light">Price Range (per kg)</h6>
                                                <div class="Price-wrapper p-1">
                                                    <div class="input-group">
                                                        <input type="text" class="form-control rounded-0"
                                                            placeholder="$1">
                                                        <span class="input-group-text bg-section-1 border-0">-</span>
                                                        <input type="text" class="form-control rounded-0"
                                                            placeholder="$100">
                                                        <button type="button"
                                                            class="btn btn-outline-dark rounded-0 ms-2"><i
                                                                class="bi bi-chevron-right"></i></button>
                                                    </div>
                                                </div>
                                            </div>

                                            <hr>
                                            <div class="fruit-types">
                                                <h6 class="p-1 fw-bold bg-light">Specific Fruit Name</h6>
                                                <div class="fruit-wrapper height-1 p-1">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" id="fruitApple">
                                                        <label class="form-check-label" for="fruitApple">
                                                            <span>Apples</span><span class="product-number">(845)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            id="fruitBanana">
                                                        <label class="form-check-label" for="fruitBanana">
                                                            <span>Bananas</span><span
                                                                class="product-number">(968)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            id="fruitStrawberry">
                                                        <label class="form-check-label" for="fruitStrawberry">
                                                            <span>Strawberries</span><span
                                                                class="product-number">(845)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            id="fruitGrapes">
                                                        <label class="form-check-label" for="fruitGrapes">
                                                            <span>Grapes</span><span class="product-number">(478)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            id="fruitPineapple">
                                                        <label class="form-check-label" for="fruitPineapple">
                                                            <span>Pineapples</span><span
                                                                class="product-number">(500)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            id="fruitCoconut">
                                                        <label class="form-check-label" for="fruitCoconut">
                                                            <span>Coconuts</span><span
                                                                class="product-number">(532)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            id="fruitDragon">
                                                        <label class="form-check-label" for="fruitDragon">
                                                            <span>Dragon Fruits</span><span
                                                                class="product-number">(452)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" id="fruitMango">
                                                        <label class="form-check-label" for="fruitMango">
                                                            <span>Mangoes</span><span
                                                                class="product-number">(610)</span>
                                                        </label>
                                                    </div>

                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            id="fruitBlueberry">
                                                        <label class="form-check-label" for="fruitBlueberry">
                                                            <span>Blueberries</span><span
                                                                class="product-number">(329)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            id="fruitWatermelon">
                                                        <label class="form-check-label" for="fruitWatermelon">
                                                            <span>Watermelons</span><span
                                                                class="product-number">(780)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" id="fruitKiwi">
                                                        <label class="form-check-label" for="fruitKiwi">
                                                            <span>Kiwis</span><span class="product-number">(288)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            id="fruitAvocado">
                                                        <label class="form-check-label" for="fruitAvocado">
                                                            <span>Avocados</span><span
                                                                class="product-number">(351)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" id="fruitPeach">
                                                        <label class="form-check-label" for="fruitPeach">
                                                            <span>Peaches</span><span
                                                                class="product-number">(312)</span>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" id="fruitLemon">
                                                        <label class="form-check-label" for="fruitLemon">
                                                            <span>Lemons</span><span class="product-number">(411)</span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>



                                            <hr>
                                            <div class="discount">
                                                <h6 class="p-1 fw-bold bg-light">Fruit Discount Range</h6>
                                                <div class="discount-wrapper p-1">
                                                    <div class="form-check">
                                                        <input class="form-check-input" name="exampleRadios"
                                                            type="radio" value="option1" id="chekDisc1">
                                                        <label class="form-check-label" for="chekDisc1">
                                                            Save 10% or More on Fresh Fruits
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" name="exampleRadios"
                                                            type="radio" value="option2" id="chekDisc2">
                                                        <label class="form-check-label" for="chekDisc2">
                                                            Save 20% or More on Seasonal Picks
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" name="exampleRadios"
                                                            type="radio" value="option3" id="chekDisc3">
                                                        <label class="form-check-label" for="chekDisc3">
                                                            Enjoy 30%+ Off Juicy Favorites
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" name="exampleRadios"
                                                            type="radio" value="option4" id="chekDisc4">
                                                        <label class="form-check-label" for="chekDisc4">
                                                            Up to 40% Off Sweet Fruits
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" name="exampleRadios"
                                                            type="radio" value="option5" id="chekDisc5">
                                                        <label class="form-check-label" for="chekDisc5">
                                                            50%+ Off Selected Organic Fruits
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" name="exampleRadios"
                                                            type="radio" value="option6" id="chekDisc6">
                                                        <label class="form-check-label" for="chekDisc6">
                                                            Save 60% on Bulk Fruit Orders
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" name="exampleRadios"
                                                            type="radio" value="option7" id="chekDisc7">
                                                        <label class="form-check-label" for="chekDisc7">
                                                            Up to 70% Off Exotic Fruits
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" name="exampleRadios"
                                                            type="radio" value="option8" id="chekDisc8">
                                                        <label class="form-check-label" for="chekDisc8">
                                                            Mega Deals: 80% Off or More!
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </nav>
                </div>
                <div class="col-12 col-xl-9">
                    <div class="shop-right-sidebar">
                        <div class="card rounded-0">
                            <div class="card-body p-2">
                                <div class="d-flex align-items-center justify-content-between bg-light p-2">
                                    <div class="product-count">657 Fresh Fruits Available</div>
                                    <div class="view-type hstack gap-2 d-none d-xl-flex">
                                        <p class="mb-0">View</p>
                                        <div>
                                            <a href="shop-grid.html" class="grid-type-3 d-flex gap-1">
                                                <span></span>
                                                <span></span>
                                                <span></span>
                                            </a>
                                        </div>
                                        <div>
                                            <a href="shop-grid-type-4.html" class="grid-type-3 d-flex gap-1 active">
                                                <span></span>
                                                <span></span>
                                                <span></span>
                                                <span></span>
                                            </a>
                                        </div>
                                    </div>
                                    <form>
                                        <div class="input-group">
                                            <span class="input-group-text bg-transparent rounded-0 border-0">Sort
                                                By</span>
                                            <select class="form-select rounded-0">
                                                <option selected>Fresh Arrivals</option>
                                                <option value="1">Most Popular</option>
                                                <option value="2">Best Discounts</option>
                                                <option value="3">Price: High to Low</option>
                                                <option value="4">Price: Low to High</option>
                                                <option value="5">Customer Ratings</option>
                                            </select>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>


                        <div class="product-grid mt-4">
                            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                                <div class="col">
                                    <div class="card border shadow-none">
                                        <div class="position-relative overflow-hidden">
                                            <div
                                                class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                                <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                                <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                                                <a href="javascript:;"><i class="bi bi-zoom-in"></i></a>
                                            </div>
                                            <a href="javascript:;">
                                                <img src="assets/images/featured-products/fruit1.jpg"
                                                    class="card-img-top" alt="..."
                                                    style="height: 220px; object-fit: cover;">
                                            </a>
                                        </div>
                                        <div class="card-body border-top">
                                            <h5 class="mb-0 fw-bold product-short-title">Avocado</h5>
                                            <p class="mb-0 product-short-name">Fresh Fruit Variety</p>
                                            <div class="product-price d-flex align-items-center gap-2 mt-2">
                                                <div class="h6 fw-bold">$458</div>
                                                <div class="h6 fw-light text-muted text-decoration-line-through">$2089
                                                </div>
                                                <div class="h6 fw-bold text-danger">(70% off)</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="card border shadow-none">
                                        <div class="position-relative overflow-hidden">
                                            <div
                                                class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                                <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                                <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                                                <a href="javascript:;"><i class="bi bi-zoom-in"></i></a>
                                            </div>
                                            <a href="javascript:;">
                                                <img src="assets/images/featured-products/Grapes.png"
                                                    class="card-img-top" alt="..."
                                                    style="height: 220px; object-fit: cover;">
                                            </a>
                                        </div>
                                        <div class="card-body border-top">
                                            <h5 class="mb-0 fw-bold product-short-title">Grapes</h5>
                                            <p class="mb-0 product-short-name">Fresh Fruit Variety</p>
                                            <div class="product-price d-flex align-items-center gap-2 mt-2">
                                                <div class="h6 fw-bold">$458</div>
                                                <div class="h6 fw-light text-muted text-decoration-line-through">$2089
                                                </div>
                                                <div class="h6 fw-bold text-danger">(70% off)</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="card border shadow-none">
                                        <div class="position-relative overflow-hidden">
                                            <div
                                                class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                                <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                                <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                                                <a href="javascript:;"><i class="bi bi-zoom-in"></i></a>
                                            </div>
                                            <a href="javascript:;">
                                                <img src="assets/images/featured-products/strawberry.jpg"
                                                    class="card-img-top" alt="..."
                                                    style="height: 220px; object-fit: cover;">
                                            </a>
                                        </div>
                                        <div class="card-body border-top">
                                            <h5 class="mb-0 fw-bold product-short-title">Strawberry</h5>
                                            <p class="mb-0 product-short-name">Fresh Fruit Variety</p>
                                            <div class="product-price d-flex align-items-center gap-2 mt-2">
                                                <div class="h6 fw-bold">$458</div>
                                                <div class="h6 fw-light text-muted text-decoration-line-through">$2089
                                                </div>
                                                <div class="h6 fw-bold text-danger">(70% off)</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="card border shadow-none">
                                        <div class="position-relative overflow-hidden">
                                            <div
                                                class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                                <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                                <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                                                <a href="javascript:;"><i class="bi bi-zoom-in"></i></a>
                                            </div>
                                            <a href="javascript:;">
                                                <img src="assets/images/featured-products/kiwi_PNG4029.png"
                                                    class="card-img-top" alt="..."
                                                    style="height: 220px; object-fit: cover;">
                                            </a>
                                        </div>
                                        <div class="card-body border-top">
                                            <h5 class="mb-0 fw-bold product-short-title">Kiwi</h5>
                                            <p class="mb-0 product-short-name">Fresh Fruit Variety</p>
                                            <div class="product-price d-flex align-items-center gap-2 mt-2">
                                                <div class="h6 fw-bold">$458</div>
                                                <div class="h6 fw-light text-muted text-decoration-line-through">$2089
                                                </div>
                                                <div class="h6 fw-bold text-danger">(70% off)</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="card border shadow-none">
                                        <div class="position-relative overflow-hidden">
                                            <div
                                                class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                                <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                                <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                                                <a href="javascript:;"><i class="bi bi-zoom-in"></i></a>
                                            </div>
                                            <a href="javascript:;">
                                                <img src="assets/images/featured-products/apple.jpg"
                                                    class="card-img-top" alt="..."
                                                    style="height: 220px; object-fit: cover;">
                                            </a>
                                        </div>
                                        <div class="card-body border-top">
                                            <h5 class="mb-0 fw-bold product-short-title">Apple</h5>
                                            <p class="mb-0 product-short-name">Fresh Fruit Variety</p>
                                            <div class="product-price d-flex align-items-center gap-2 mt-2">
                                                <div class="h6 fw-bold">$458</div>
                                                <div class="h6 fw-light text-muted text-decoration-line-through">$2089
                                                </div>
                                                <div class="h6 fw-bold text-danger">(70% off)</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="card border shadow-none">
                                        <div class="position-relative overflow-hidden">
                                            <div
                                                class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                                <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                                <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                                                <a href="javascript:;"><i class="bi bi-zoom-in"></i></a>
                                            </div>
                                            <a href="javascript:;">
                                                <img src="assets/images/featured-products/orange.jpg"
                                                    class="card-img-top" alt="..." style="height: 220px; ">
                                            </a>
                                        </div>
                                        <div class="card-body border-top">
                                            <h5 class="mb-0 fw-bold product-short-title">Orange</h5>
                                            <p class="mb-0 product-short-name">Fresh Fruit Variety</p>
                                            <div class="product-price d-flex align-items-center gap-2 mt-2">
                                                <div class="h6 fw-bold">$458</div>
                                                <div class="h6 fw-light text-muted text-decoration-line-through">$2089
                                                </div>
                                                <div class="h6 fw-bold text-danger">(70% off)</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="card border shadow-none">
                                        <div class="position-relative overflow-hidden">
                                            <div
                                                class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                                <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                                <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                                                <a href="javascript:;"><i class="bi bi-zoom-in"></i></a>
                                            </div>
                                            <a href="javascript:;">
                                                <img src="assets/images/featured-products/watermelon.jpg"
                                                    class="card-img-top" alt="..."
                                                    style="height: 220px; object-fit: cover;">
                                            </a>
                                        </div>
                                        <div class="card-body border-top">
                                            <h5 class="mb-0 fw-bold product-short-title">Watermelon</h5>
                                            <p class="mb-0 product-short-name">Fresh Fruit Variety</p>
                                            <div class="product-price d-flex align-items-center gap-2 mt-2">
                                                <div class="h6 fw-bold">$458</div>
                                                <div class="h6 fw-light text-muted text-decoration-line-through">$2089
                                                </div>
                                                <div class="h6 fw-bold text-danger">(70% off)</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="card border shadow-none">
                                        <div class="position-relative overflow-hidden">
                                            <div
                                                class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                                <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                                <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                                                <a href="javascript:;"><i class="bi bi-zoom-in"></i></a>
                                            </div>
                                            <a href="javascript:;">
                                                <img src="assets/images/featured-products/Mangosteen.jpeg"
                                                    class="card-img-top" alt="..."
                                                    style="height: 220px; object-fit: cover;">
                                            </a>
                                        </div>
                                        <div class="card-body border-top">
                                            <h5 class="mb-0 fw-bold product-short-title">Mangosteen</h5>
                                            <p class="mb-0 product-short-name">Fresh Fruit Variety</p>
                                            <div class="product-price d-flex align-items-center gap-2 mt-2">
                                                <div class="h6 fw-bold">$458</div>
                                                <div class="h6 fw-light text-muted text-decoration-line-through">$2089
                                                </div>
                                                <div class="h6 fw-bold text-danger">(70% off)</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="card border shadow-none">
                                        <div class="position-relative overflow-hidden">
                                            <div
                                                class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                                <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                                <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                                                <a href="javascript:;"><i class="bi bi-zoom-in"></i></a>
                                            </div>
                                            <a href="javascript:;">
                                                <img src="assets/images/new-arrival/Blueberry.jpeg" class="card-img-top"
                                                    alt="..." style="height: 220px; object-fit: cover;">
                                            </a>
                                        </div>
                                        <div class="card-body border-top">
                                            <h5 class="mb-0 fw-bold product-short-title">Blueberry</h5>
                                            <p class="mb-0 product-short-name">Fresh Fruit Variety</p>
                                            <div class="product-price d-flex align-items-center gap-2 mt-2">
                                                <div class="h6 fw-bold">$458</div>
                                                <div class="h6 fw-light text-muted text-decoration-line-through">$2089
                                                </div>
                                                <div class="h6 fw-bold text-danger">(70% off)</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="card border shadow-none">
                                        <div class="position-relative overflow-hidden">
                                            <div
                                                class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                                <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                                <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                                                <a href="javascript:;"><i class="bi bi-zoom-in"></i></a>
                                            </div>
                                            <a href="javascript:;">
                                                <img src="assets/images/new-arrival/Durian.jpg" class="card-img-top"
                                                    alt="..." style="height: 220px; object-fit: cover;">
                                            </a>
                                        </div>
                                        <div class="card-body border-top">
                                            <h5 class="mb-0 fw-bold product-short-title">Durian</h5>
                                            <p class="mb-0 product-short-name">Fresh Fruit Variety</p>
                                            <div class="product-price d-flex align-items-center gap-2 mt-2">
                                                <div class="h6 fw-bold">$458</div>
                                                <div class="h6 fw-light text-muted text-decoration-line-through">$2089
                                                </div>
                                                <div class="h6 fw-bold text-danger">(70% off)</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="card border shadow-none">
                                        <div class="position-relative overflow-hidden">
                                            <div
                                                class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                                <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                                <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                                                <a href="javascript:;"><i class="bi bi-zoom-in"></i></a>
                                            </div>
                                            <a href="javascript:;">
                                                <img src="assets/images/new-arrival/Lemon.png" class="card-img-top"
                                                    alt="..." style="height: 220px; object-fit: cover;">
                                            </a>
                                        </div>
                                        <div class="card-body border-top">
                                            <h5 class="mb-0 fw-bold product-short-title">Lemon</h5>
                                            <p class="mb-0 product-short-name">Fresh Fruit Variety</p>
                                            <div class="product-price d-flex align-items-center gap-2 mt-2">
                                                <div class="h6 fw-bold">$458</div>
                                                <div class="h6 fw-light text-muted text-decoration-line-through">$2089
                                                </div>
                                                <div class="h6 fw-bold text-danger">(70% off)</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="card border shadow-none">
                                        <div class="position-relative overflow-hidden">
                                            <div
                                                class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                                <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                                <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                                                <a href="javascript:;"><i class="bi bi-zoom-in"></i></a>
                                            </div>
                                            <a href="javascript:;">
                                                <img src="assets/images/new-arrival/Longan.jpg" class="card-img-top"
                                                    alt="..." style="height: 220px; object-fit: cover;">
                                            </a>
                                        </div>
                                        <div class="card-body border-top">
                                            <h5 class="mb-0 fw-bold product-short-title">Longan</h5>
                                            <p class="mb-0 product-short-name">Fresh Fruit Variety</p>
                                            <div class="product-price d-flex align-items-center gap-2 mt-2">
                                                <div class="h6 fw-bold">$458</div>
                                                <div class="h6 fw-light text-muted text-decoration-line-through">$2089
                                                </div>
                                                <div class="h6 fw-bold text-danger">(70% off)</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="card border shadow-none">
                                        <div class="position-relative overflow-hidden">
                                            <div
                                                class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                                <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                                <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                                                <a href="javascript:;"><i class="bi bi-zoom-in"></i></a>
                                            </div>
                                            <a href="javascript:;">
                                                <img src="assets/images/new-arrival/Lychee.jpg" class="card-img-top"
                                                    alt="..." style="height: 220px; object-fit: cover;">
                                            </a>
                                        </div>
                                        <div class="card-body border-top">
                                            <h5 class="mb-0 fw-bold product-short-title">Lychee</h5>
                                            <p class="mb-0 product-short-name">Fresh Fruit Variety</p>
                                            <div class="product-price d-flex align-items-center gap-2 mt-2">
                                                <div class="h6 fw-bold">$458</div>
                                                <div class="h6 fw-light text-muted text-decoration-line-through">$2089
                                                </div>
                                                <div class="h6 fw-bold text-danger">(70% off)</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="card border shadow-none">
                                        <div class="position-relative overflow-hidden">
                                            <div
                                                class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                                <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                                <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                                                <a href="javascript:;"><i class="bi bi-zoom-in"></i></a>
                                            </div>
                                            <a href="javascript:;">
                                                <img src="assets/images/new-arrival/mango.jpg" class="card-img-top"
                                                    alt="..." style="height: 220px; object-fit: cover;">
                                            </a>
                                        </div>
                                        <div class="card-body border-top">
                                            <h5 class="mb-0 fw-bold product-short-title">Mango</h5>
                                            <p class="mb-0 product-short-name">Fresh Fruit Variety</p>
                                            <div class="product-price d-flex align-items-center gap-2 mt-2">
                                                <div class="h6 fw-bold">$458</div>
                                                <div class="h6 fw-light text-muted text-decoration-line-through">$2089
                                                </div>
                                                <div class="h6 fw-bold text-danger">(70% off)</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="card border shadow-none">
                                        <div class="position-relative overflow-hidden">
                                            <div
                                                class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                                <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                                <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                                                <a href="javascript:;"><i class="bi bi-zoom-in"></i></a>
                                            </div>
                                            <a href="javascript:;">
                                                <img src="assets/images/new-arrival/Pomegranate.jpg"
                                                    class="card-img-top" alt="..."
                                                    style="height: 220px; object-fit: cover;">
                                            </a>
                                        </div>
                                        <div class="card-body border-top">
                                            <h5 class="mb-0 fw-bold product-short-title">Pomegranate</h5>
                                            <p class="mb-0 product-short-name">Fresh Fruit Variety</p>
                                            <div class="product-price d-flex align-items-center gap-2 mt-2">
                                                <div class="h6 fw-bold">$458</div>
                                                <div class="h6 fw-light text-muted text-decoration-line-through">$2089
                                                </div>
                                                <div class="h6 fw-bold text-danger">(70% off)</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="card border shadow-none">
                                        <div class="position-relative overflow-hidden">
                                            <div
                                                class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0">
                                                <a href="javascript:;"><i class="bi bi-heart"></i></a>
                                                <a href="javascript:;"><i class="bi bi-basket3"></i></a>
                                                <a href="javascript:;"><i class="bi bi-zoom-in"></i></a>
                                            </div>
                                            <a href="javascript:;">
                                                <img src="assets/images/best-sellar/Dragon_fruit.jpg"
                                                    class="card-img-top" alt="..."
                                                    style="height: 220px; object-fit: cover;">
                                            </a>
                                        </div>
                                        <div class="card-body border-top">
                                            <h5 class="mb-0 fw-bold product-short-title">Dragon Fruit</h5>
                                            <p class="mb-0 product-short-name">Fresh Fruit Variety</p>
                                            <div class="product-price d-flex align-items-center gap-2 mt-2">
                                                <div class="h6 fw-bold">$458</div>
                                                <div class="h6 fw-light text-muted text-decoration-line-through">$2089
                                                </div>
                                                <div class="h6 fw-bold text-danger">(70% off)</div>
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
            <!--end row-->
        </div>
    </section>
    <!--start product details-->




</div>
<!--end page content-->
<?php include 'footer.php'; ?>