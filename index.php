<?php
// index.php (Halaman Utama/Dashboard)
ob_start(); // Tambahkan ini di BARIS PALING ATAS
session_start();
include 'koneksi.php'; 

// Cek apakah user sudah login. Jika belum, arahkan ke halaman login.
if (!isset($_SESSION['is_login']) || $_SESSION['is_login'] !== true) {
    // Fungsi header() dan exit() sudah benar, ob_start() membantu menghindari error.
    header("Location: login.php?status=not_logged_in"); 
    exit();
}

// Ambil nama pengguna dari sesi untuk ditampilkan
// Pastikan variabel 'pelanggan' disetel di login.php
$nama_user = $_SESSION['pelanggan']; 

// Anda bisa menambahkan ob_end_flush() di akhir script, tapi biasanya tidak diperlukan jika script berakhir dengan normal
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Restoran</title>
    <link rel="icon" type="image/png" href="./assets/images/logo wayang.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous" />
    <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <link rel="stylesheet" href="./assets/css/style.css" />
    <style>
    header.scrolled .menus>ul>li::after {
        background-color: var(--text-color-white);
    }
    </style>
</head>

<body>

    <div class="loader">
        <img src="./assets/images/logo wayang.png">
        <p>Restoran</p>
        <div class="loader-ellipses">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>

    <header>
        <div class="container header my-3 d-none d-lg-flex">
            <div class="logo">
                <a href="./index.html">
                    <img src="./assets/images/logo wayang.png">
                    <h1 class="mb-0">Warung Nusa Rasa</h1>
                </a>
            </div>

            <div class="icons">
                <a class="text-decoration-none" id="searchBtn" href="#"></a>
                <a class="text-decoration-none" id="shoppingbutton" href="#"></a>
            </div>
        </div>
        <div class="menus">
            <ul class="d-flex mb-0">
                <li class="list-unstyled py-2">
                    <a class="text-decoration-none text-uppercase p-4" href="./index.html">Home</a>
                </li>
                <li class="list-unstyled py-2">
                    <a class="text-decoration-none text-uppercase p-4" href="./about.html">About</a>
                </li>
                <li class="list-unstyled py-2">
                    <a class="text-decoration-none text-uppercase p-4" href="./menu.html">Menu</a>
                </li>
                <li class="list-unstyled py-2">
                    <a class="text-decoration-none text-uppercase p-4" href="./contact.html">Contact</a>
                </li>
                <li class="list-unstyled py-2">
                    <a class="text-decoration-none text-uppercase p-4" href="./logout.php">Logout</a>
                </li>
            </ul>
        </div>
        <div class="d-flex justify-content-around py-3 align-items-center d-lg-none">
            <div id="hamburger">
                <i class="fa fa-2x fa-bars me-3 text-white"></i>
            </div>
            <div class="mobile-nav-logo">
                <div class="logo">
                    <a href="./index.html">
                        <h1 class="mb-0">Warung Nusa Rasa</h1>
                    </a>
                </div>
            </div>
            <div class="mobile-nav-icons">
                <div class="icons">
                    <a class="text-decoration-none" id="searchBtnMobile" href="#">
                        <i class="fa fa-search me-3"></i>
                    </a>
                    <a class="text-decoration-none" id="shoppingbuttonMobile" href="#">
                        <i class="fa fa-shopping-bag me-3"></i>
                    </a>
                </div>
            </div>
            <div class="position-fixed w-75 bg-white h-100 top-0 start-0" id="mobile-menu">
                <div id="hamburger-cross" class="d-flex justify-content-end align-items-center py-2">
                    <i class="fa fa-2x fa-plus me-3 "></i>
                </div>
                <div class="menus">
                    <ul class="d-flex flex-column ps-2 mb-0 mt-4">
                        <li class="list-unstyled py-2">
                            <a class="text-dark text-decoration-none text-uppercase p-4" href="#">Home</a>
                        </li>
                        <li class="list-unstyled py-2">
                            <a class="text-dark text-decoration-none text-uppercase p-4" href="./about.html">About</a>
                        </li>
                        <li class="list-unstyled py-2">
                            <a class="text-dark text-decoration-none text-uppercase p-4"
                                href="./reservation.html">Reservation</a>
                        </li>
                        <li class="list-unstyled py-2">
                            <a class="text-dark text-decoration-none text-uppercase p-4" href="./menu.html">Menu</a>
                        </li>
                        <li class="list-unstyled py-2">
                            <a class="text-dark text-decoration-none text-uppercase p-4"
                                href="./contact.html">Contact</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </header>

    <div class="search-bar d-none" id="search-container">
        <div class="close-btn" id="search-close-btn">
            <i class="fa fa-close"></i>
        </div>
        <div class="search-bar-wrapper">
            <input type="search" placeholder="Enter any text here..." />
            <div class="search-button">
                <a href="#"><i class="fa fa-search"></i></a>
            </div>
        </div>
    </div>

    <div class="shopping-cart">
        <div class="shopping-cart-header d-flex justify-content-between">
            <h2>Review your Cart</h2>
            <i class="fa fa-close"></i>
        </div>
        <div class="shopping-cart-body">
            <div class="row shopping-cart-item d-flex justify-content-between">
                <div class="col-2 d-flex align-items-center">
                    <img src="./assets/images/product-2a.jpg" alt="">
                </div>
                <div class="col-8">
                    <h3>The Cracker Barrel's Country Boy Breakfast</h3>
                    <div class="shopping-cart-counter">
                        <i class="fa fa-minus"></i>
                        <span>1</span>
                        <i class="fa fa-plus"></i>
                    </div>
                </div>
                <div class="col-2 item-price d-flex align-items-end">
                    <p class="mb-0 text-center">$ 25.0</p>
                </div>
            </div>
            <div class="row shopping-cart-item d-flex justify-content-between">
                <div class="col-2 d-flex align-items-center">
                    <img src="./assets/images/product-2b.jpg" alt="">
                </div>
                <div class="col-8">
                    <h3>Old Timer's Meat Breakfast</h3>
                    <div class="shopping-cart-counter">
                        <i class="fa fa-minus"></i>
                        <span>1</span>
                        <i class="fa fa-plus"></i>
                    </div>
                </div>
                <div class="col-2 item-price d-flex align-items-end">
                    <p class="mb-0 text-center">$ 12.0</p>
                </div>
            </div>
            <div class="row shopping-cart-item d-flex justify-content-between">
                <div class="col-2 d-flex align-items-center">
                    <img src="./assets/images/product-2c.jpg" alt="">
                </div>
                <div class="col-8">
                    <h3>Uncle Herschel's Favorite</h3>
                    <div class="shopping-cart-counter">
                        <i class="fa fa-minus"></i>
                        <span>1</span>
                        <i class="fa fa-plus"></i>
                    </div>
                </div>
                <div class="col-2 item-price d-flex align-items-end">
                    <p class="mb-0 text-center">$ 25.0</p>
                </div>
            </div>
            <div class="row shopping-cart-item d-flex justify-content-between">
                <div class="col-2 d-flex align-items-center">
                    <img src="./assets/images/product-2d.jpg" alt="">
                </div>
                <div class="col-8">
                    <h3>Grandpa's Country Fried Breakfast</h3>
                    <div class="shopping-cart-counter">
                        <i class="fa fa-minus"></i>
                        <span>1</span>
                        <i class="fa fa-plus"></i>
                    </div>
                </div>
                <div class="col-2 item-price d-flex align-items-end">
                    <p class="mb-0 text-center">$ 30.0</p>
                </div>
            </div>
        </div>
        <div class="shopping-cart-footer">
            <div class="d-flex justify-content-between px-3 py-2">
                <div>
                    <h2 class="mb-0">Subtotal</h2>
                    <p class="mb-0">Shipping & taxes calculated at checkout</p>
                </div>
                <div class="d-flex align-items-end">
                    <p class="footet-total-price mb-0">$ 92.0</p>
                </div>
            </div>
            <div class="d-flex justify-content-between px-2">
                <div class="footer-checkout">
                    <div class="anim-layer"></div>
                    <a href="#">Checkout</a>
                </div>
                <div class="footer-shopping">
                    <div class="anim-layer"></div>
                    <a href="#">Continue Shopping</a>
                </div>
            </div>
        </div>
    </div>

    <main>
        <section class="banner py-5">
            <div class="container py-5">
                <div class="row">
                    <div class="col-md-6 banner-content pe-5" data-aos="fade-right" data-aos-delay="3000">
                        <h1 class="display-2">Rempah Berbicara <br> Rasa Bercerita</h1>
                        <p>
                            Masakan Nusantara adalah cerminan dari kekayaan geografis dan budaya Indonesia yang luar
                            biasa, menyajikan simfoni rasa yang tak tertandingi di dunia. Dibentuk oleh perpaduan ribuan
                            rempah-rempah asli seperti kunyit, jahe, serai, dan kluwek, setiap hidangan tradisional
                            membawa kisah unik dari daerah asalnya.
                        </p>
                        <div class="book-a-table">
                            <div class="anim-layer"></div>
                            <a href="#">Book a table</a>
                        </div>
                    </div>
                    <div class="col-md-6 banner-img" data-aos="fade-left" data-aos-delay="3000">
                        <img class="img img-fluid mt-5 mt-lg-0" src="./assets/images/banner-img.png" alt="">
                    </div>
                </div>
            </div>
        </section>

        <section class="services my-5 py-5">
            <div class="container">
                <div class="row gy-4">
                    <div class="col-md-3">
                        <div class="cards px-4 py-5" data-aos="fade-right">
                            <div class="anim-layer"></div>
                            <div class="icon">
                                <i class="fa fa-3x fa-user-tie mb-4"></i>
                            </div>
                            <div class="heading">
                                <h5>Master Chefs</h5>
                            </div>
                            <div class="para">
                                <p>Dimasak langsung oleh koki berpengalaman yang ahli dalam menyajikan cita rasa khas
                                    Nusantara dengan sentuhan modern.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="cards px-4 py-5" data-aos="fade-down">
                            <div class="anim-layer"></div>
                            <div class="icon">
                                <i class="fa fa-3x fa-utensils mb-4"></i>
                            </div>
                            <div class="heading">
                                <h5>Quality Food</h5>
                            </div>
                            <div class="para">
                                <p>Kami hanya menggunakan bahan-bahan segar dan berkualitas tinggi untuk menjaga rasa
                                    dan keaslian setiap hidangan.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="cards px-4 py-5" data-aos="fade-up">
                            <div class="anim-layer"></div>
                            <div class="icon">
                                <i class="fa fa-3x fa-cart-plus mb-4"></i>
                            </div>
                            <div class="heading">
                                <h5>Online Order</h5>
                            </div>
                            <div class="para">
                                <p>Pesan makanan favorit Anda kapan saja dengan mudah melalui layanan pemesanan online
                                    yang cepat dan praktis.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="cards px-4 py-5" data-aos="fade-left">
                            <div class="anim-layer"></div>
                            <div class="icon">
                                <i class="fa fa-3x fa-headset mb-4"></i>
                            </div>
                            <div class="heading">
                                <h5>24/7 Service</h5>
                            </div>
                            <div class="para">
                                <p>Layanan kami siap membantu Anda selama 24 jam setiap hari untuk memastikan kenyamanan
                                    dan kepuasan pelanggan.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="about-us py-5 my-5">
            <div class="container">
                <div class="row gy-5 g-lg-5 align-items-center">
                    <div class="col-lg-6 about-img-box">
                        <div class="row g-3">
                            <div class="col-6" data-aos="fade-right">
                                <img class="img-fluid rounded w-100" src="./assets/images/makanan-padang.jpg">
                            </div>
                            <div class="col-6 text-right" data-aos="fade-down">
                                <img class="img-fluid rounded w-75" src="./assets/images/pecel1.jpg">
                            </div>
                            <div class="col-6 text-end" data-aos="fade-right">
                                <img class="img-fluid rounded w-75" src="./assets/images/rumah-padang1.png">
                            </div>
                            <div class="col-6 text-end" data-aos="fade-up">
                                <img class="img-fluid rounded w-100"
                                    src="./assets/images/restoran-arsitektur-jawa1.jpg">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 about-content" data-aos="fade-left">
                        <h5 class="section-title">About Us</h5>
                        <h2 class="mb-4 dis">Welcome to <i class="fa fa-utensils  me-2"></i>Warung Nusa Rasa</h2>
                        <p class="mb-4">Selamat datang di Warung Nusa Rasa, tempat di mana cita rasa tradisional
                            Indonesia berpadu dengan suasana hangat dan penuh keakraban.
                            Kami menghadirkan beragam hidangan autentik dari berbagai daerah Nusantara, disajikan dengan
                            bahan-bahan pilihan dan rasa yang menggugah selera.</p>
                        <div class="row g-4 mb-4 about-extra">
                            <div class="col-sm-6">
                            </div>
                            <div class="col-sm-6">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="our-menu py-5 my-5">
            <div class="container">
                <div class="row" data-aos="fade-right">
                    <div class="section-title text-center">
                        <h5>Our Menu</h5>
                        <h2 class="display-5 fw-bold">Tasty And Good Price</h2>
                    </div>
                </div>
                <div class="row  position-relative">
                    <div data-aos="fade-left" class="slider slider-indicators-wrapper justify-content-center">
                        <div class="slider-indicators">
                            <div class="indicators-icon active text-center">
                                <i class="fas fa-coffee fa-2x"></i>
                            </div>
                            <div class="indicators-title text-center">
                                <h5>
                                    Breakfast
                                </h5>
                            </div>
                        </div>
                        <div class="slider-indicators">
                            <div class="indicators-icon text-center">
                                <i class="fas fa-utensils fa-2x"></i>
                            </div>
                            <div class="indicators-title text-center">
                                <h5>
                                    Lunch
                                </h5>
                            </div>
                        </div>
                        <div class="slider-indicators">
                            <div class="indicators-icon text-center">
                                <i class="fas fa-hamburger fa-2x"></i>
                            </div>
                            <div class="indicators-title text-center">
                                <h5>
                                    Dinner
                                </h5>
                            </div>
                        </div>
                        <div class="slider-indicators">
                            <div class="indicators-icon text-center">
                                <i class="fas fa-ice-cream fa-2x"></i>
                            </div>
                            <div class="indicators-title text-center">
                                <h5>
                                    Desserts
                                </h5>
                            </div>
                        </div>
                        <div class="slider-indicators">
                            <div class="indicators-icon text-center">
                                <i class="fas fa-cocktail fa-2x"></i>
                            </div>
                            <div class="indicators-title text-center">
                                <h5>
                                    Drink
                                </h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="our-menus" class="slider" data-aos="fade-up">
                    <div>
                        <!-- breakfast -->
                        <div class="row my-5 py-3">
                            <div class="col-lg-5">
                                <div class="pb-5 pb-lg-0">
                                    <img width="90%" src="./assets/images/bubur-ayam1.png" alt="">
                                </div>
                            </div>
                            <!-- menu breakfast -->
                            <div class="col-lg-7">
                                <div class="item-wrapper d-flex justify-content-between">
                                    <div class="item-left">
                                        <h5>Nasi Uduk</h5>
                                        <p>Nasi yang dimasak dengan santan dan rempah seperti serai, daun salam, dan
                                            pandan.
                                            Disajikan dengan: telur dadar, sambal kacang, tempe orek, ayam goreng, dan
                                            bawang goreng.</p>
                                    </div>
                                    <div class="item-right">
                                        <span class="item-price">
                                            <span class="price-symbol">Rp</span>
                                            18k</span>
                                        <div class="item-btn">
                                            <a href="#">Order</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="item-wrapper d-flex justify-content-between">
                                    <div class="item-left">
                                        <h5>Bubur Ayam</h5>
                                        <p>Bubur nasi lembut disajikan dengan suwiran ayam, kerupuk, bawang goreng,
                                            sambal, dan kecap.</p>
                                    </div>
                                    <div class="item-right">
                                        <span class="item-price">
                                            <span class="price-symbol">Rp</span>
                                            15k</span>
                                        <div class="item-btn">
                                            <a href="#">Order</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="item-wrapper d-flex justify-content-between">
                                    <div class="item-left">
                                        <h5>Lontong Sayur</h5>
                                        <p>Potongan lontong (nasi padat) disiram kuah santan dengan sayur labu siam,
                                            tahu, tempe, dan telur. </p>
                                    </div>
                                    <div class="item-right">
                                        <span class="item-price">
                                            <span class="price-symbol">Rp</span>
                                            17k</span>
                                        <div class="item-btn">
                                            <a href="#">Order</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="item-wrapper d-flex justify-content-between">
                                    <div class="item-left">
                                        <h5>Nasi Kuning</h5>
                                        <p>Nasi berwarna kuning dari kunyit, dimasak dengan santan dan rempah.</p>
                                    </div>
                                    <div class="item-right">
                                        <span class="item-price">
                                            <span class="price-symbol">Rp</span>
                                            20k</span>
                                        <div class="item-btn">
                                            <a href="#">Order</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="item-wrapper d-flex justify-content-between">
                                    <div class="item-left">
                                        <h5>Pecel</h5>
                                        <p>Sayuran rebus seperti kangkung, tauge, dan kacang panjang disiram sambal
                                            kacang.</p>
                                    </div>
                                    <div class="item-right">
                                        <span class="item-price">
                                            <span class="price-symbol">Rp</span>
                                            15k</span>
                                        <div class="item-btn">
                                            <a href="#">Order</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- launch -->
                    <div>
                        <div class="row my-5 py-3 ">
                            <div class="col-lg-5">
                                <div class="pb-5 pb-lg-0">
                                    <img width="90%" src="./assets/images/ayam-penyet1.png" alt="">
                                </div>
                            </div>
                            <!-- menu launch -->
                            <div class="col-lg-7">
                                <div class="item-wrapper d-flex justify-content-between">
                                    <div class="item-left">
                                        <h5>Nasi Padang</h5>
                                        <p>Nasi putih disajikan dengan berbagai lauk seperti rendang, ayam pop, sambal
                                            ijo, daun singkong, dan gulai.</p>
                                    </div>
                                    <div class="item-right">
                                        <span class="item-price">
                                            <span class="price-symbol">Rp</span>
                                            40k</span>
                                        <div class="item-btn">
                                            <a href="#">Order</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="item-wrapper d-flex justify-content-between">
                                    <div class="item-left">
                                        <h5>Ayam Penyet</h5>
                                        <p>Ayam goreng yang dipenyet bersama sambal terasi pedas, disajikan dengan
                                            lalapan dan nasi hangat.</p>
                                    </div>
                                    <div class="item-right">
                                        <span class="item-price">
                                            <span class="price-symbol">Rp</span>
                                            30k</span>
                                        <div class="item-btn">
                                            <a href="#">Order</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="item-wrapper d-flex justify-content-between">
                                    <div class="item-left">
                                        <h5>Nasi Liwet</h5>
                                        <p>Nasi gurih dimasak dengan santan, serai, dan daun salam, biasanya disajikan
                                            dengan ayam suwir, telur pindang, dan sambal.</p>
                                    </div>
                                    <div class="item-right">
                                        <span class="item-price">
                                            <span class="price-symbol">Rp</span>
                                            25k</span>
                                        <div class="item-btn">
                                            <a href="#">Order</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="item-wrapper d-flex justify-content-between">
                                    <div class="item-left">
                                        <h5>Rawon</h5>
                                        <p>Sup daging sapi berkuah hitam dari kluwek, disajikan dengan nasi, tauge,
                                            sambal, dan telur asin.</p>
                                    </div>
                                    <div class="item-right">
                                        <span class="item-price">
                                            <span class="price-symbol">Rp</span>
                                            35k</span>
                                        <div class="item-btn">
                                            <a href="#">Order</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="item-wrapper d-flex justify-content-between">
                                    <div class="item-left">
                                        <h5>Ikan Bakar Rica - Rica</h5>
                                        <p>Ikan laut atau air tawar dibakar dan dilumuri sambal rica pedas khas Manado.
                                        </p>
                                    </div>
                                    <div class="item-right">
                                        <span class="item-price">
                                            <span class="price-symbol">Rp</span>
                                            45k</span>
                                        <div class="item-btn">
                                            <a href="#">Order</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- dinner -->
                    <div>
                        <div class="row my-5 py-3 ">
                            <div class="col-lg-5">
                                <div class="pb-5 pb-lg-0">
                                    <img width="90%" src="./assets/images/kerak-telor1.png" alt="">
                                </div>
                            </div>
                            <!-- menu dinner -->
                            <div class="col-lg-7">
                                <div class="item-wrapper d-flex justify-content-between">
                                    <div class="item-left">
                                        <h5>Mie Aceh</h5>
                                        <p>Mie kuning tebal dengan bumbu rempah khas Aceh, disajikan dengan daging sapi
                                            atau udang, dan tambahan acar bawang serta emping.</p>
                                    </div>
                                    <div class="item-right">
                                        <span class="item-price">
                                            <span class="price-symbol">Rp</span>
                                            30k</span>
                                        <div class="item-btn">
                                            <a href="#">Order</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="item-wrapper d-flex justify-content-between">
                                    <div class="item-left">
                                        <h5>Kerak Telor</h5>
                                        <p>Makanan khas Betawi dari beras ketan, telur bebek, dan serundeng kelapa
                                            sangrai yang gurih dan harum.</p>
                                    </div>
                                    <div class="item-right">
                                        <span class="item-price">
                                            <span class="price-symbol">Rp</span>
                                            22k</span>
                                        <div class="item-btn">
                                            <a href="#">Order</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="item-wrapper d-flex justify-content-between">
                                    <div class="item-left">
                                        <h5>Sate Madura</h5>
                                        <p>Daging ayam atau kambing dibakar dengan bumbu kacang kental, disajikan
                                            bersama lontong dan bawang goreng.</p>
                                    </div>
                                    <div class="item-right">
                                        <span class="item-price">
                                            <span class="price-symbol">Rp</span>
                                            30k</span>
                                        <div class="item-btn">
                                            <a href="#">Order</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="item-wrapper d-flex justify-content-between">
                                    <div class="item-left">
                                        <h5>Soto Lamongan</h5>
                                        <p>Kuah kuning gurih dari ayam kampung, disajikan dengan koya, telur rebus, dan
                                            sambal.</p>
                                    </div>
                                    <div class="item-right">
                                        <span class="item-price">
                                            <span class="price-symbol">Rp</span>
                                            22k</span>
                                        <div class="item-btn">
                                            <a href="#">Order</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="item-wrapper d-flex justify-content-between">
                                    <div class="item-left">
                                        <h5>Nasi Goreng</h5>
                                        <p>Nasi yang digoreng dengan bumbu bawang, kecap manis, dan telur, sering
                                            ditambah ayam, sosis, atau seafood.</p>
                                    </div>
                                    <div class="item-right">
                                        <span class="item-price">
                                            <span class="price-symbol">Rp</span>
                                            25k</span>
                                        <div class="item-btn">
                                            <a href="#">Order</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- dessert -->
                    <div>
                        <div class="row my-5 py-3 ">
                            <div class="col-lg-5">
                                <div class="pb-5 pb-lg-0">
                                    <img width="90%" src="./assets/images/es-pisang-ijo1.png" alt="">
                                </div>
                            </div>
                            <!-- menu dessert  -->
                            <div class="col-lg-7">
                                <div class="item-wrapper d-flex justify-content-between">
                                    <div class="item-left">
                                        <h5>Es Cendol / Dawet</h5>
                                        <p>Minuman manis dari tepung beras berbentuk cendol hijau, disajikan dengan
                                            santan dan gula merah cair, disajikan dingin.</p>
                                    </div>
                                    <div class="item-right">
                                        <span class="item-price">
                                            <span class="price-symbol">Rp</span>
                                            15k</span>
                                        <div class="item-btn">
                                            <a href="#">Order</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="item-wrapper d-flex justify-content-between">
                                    <div class="item-left">
                                        <h5>Es Pisang Ijo</h5>
                                        <p>Pisang dibungkus adonan hijau dari tepung beras dan pandan, disajikan dengan
                                            sirup merah dan susu kental manis di atas es serut.</p>
                                    </div>
                                    <div class="item-right">
                                        <span class="item-price">
                                            <span class="price-symbol">Rp</span>
                                            18k</span>
                                        <div class="item-btn">
                                            <a href="#">Order</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="item-wrapper d-flex justify-content-between">
                                    <div class="item-left">
                                        <h5>Kolak Pisang</h5>
                                        <p>Pisang kepok direbus bersama santan, gula merah, dan daun pandan. Sering
                                            disajikan hangat, terutama saat Ramadan.</p>
                                    </div>
                                    <div class="item-right">
                                        <span class="item-price">
                                            <span class="price-symbol">Rp</span>
                                            12k</span>
                                        <div class="item-btn">
                                            <a href="#">Order</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="item-wrapper d-flex justify-content-between">
                                    <div class="item-left">
                                        <h5>Getuk</h5>
                                        <p>Olahan singkong yang dihaluskan dan dicampur gula serta kelapa parut, sering
                                            diberi pewarna alami seperti pandan atau ubi ungu.</p>
                                    </div>
                                    <div class="item-right">
                                        <span class="item-price">
                                            <span class="price-symbol">Rp</span>
                                            10k</span>
                                        <div class="item-btn">
                                            <a href="#">Order</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="item-wrapper d-flex justify-content-between">
                                    <div class="item-left">
                                        <h5>Klepon</h5>
                                        <p>Kue bola kecil dari tepung ketan, berisi gula merah cair dan dilapisi kelapa
                                            parut. Rasanya manis legit dan lembut.</p>
                                    </div>
                                    <div class="item-right">
                                        <span class="item-price">
                                            <span class="price-symbol">Rp</span>
                                            7k</span>
                                        <div class="item-btn">
                                            <a href="#">Order</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- drink -->
                    <div>
                        <div class="row my-5 py-3 ">
                            <div class="col-lg-5">
                                <div class="pb-5 pb-lg-0">
                                    <img width="90%" src="./assets/images/jahe1.png" alt="">
                                    <img width="65%" src="./assets/images/es-degan.png" alt="">
                                </div>
                            </div>
                            <!-- menu drink  -->
                            <div class="col-lg-7">
                                <div class="item-wrapper d-flex justify-content-between">
                                    <div class="item-left">
                                        <h5>Wedang Jahe</h5>
                                        <p>Minuman hangat dari jahe segar, gula merah, dan kadang ditambah serai atau
                                            kayu manis untuk rasa dan aroma yang menenangkan.</p>
                                    </div>
                                    <div class="item-right">
                                        <span class="item-price">
                                            <span class="price-symbol">Rp</span>
                                            12k</span>
                                        <div class="item-btn">
                                            <a href="#">Order</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="item-wrapper d-flex justify-content-between">
                                    <div class="item-left">
                                        <h5>Bajigur</h5>
                                        <p>Minuman tradisional khas Sunda dari santan, gula aren, dan jahe. Disajikan
                                            hangat, cocok untuk cuaca dingin atau malam hari.</p>
                                    </div>
                                    <div class="item-right">
                                        <span class="item-price">
                                            <span class="price-symbol">Rp</span>
                                            13k</span>
                                        <div class="item-btn">
                                            <a href="#">Order</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="item-wrapper d-flex justify-content-between">
                                    <div class="item-left">
                                        <h5>Bandrek</h5>
                                        <p>Minuman hangat berempah dari jahe, kayu manis, cengkeh, dan gula merah.
                                            Kadang ditambah susu untuk rasa lebih lembut.</p>
                                    </div>
                                    <div class="item-right">
                                        <span class="item-price">
                                            <span class="price-symbol">Rp</span>
                                            15k</span>
                                        <div class="item-btn">
                                            <a href="#">Order</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="item-wrapper d-flex justify-content-between">
                                    <div class="item-left">
                                        <h5>Es Legen</h5>
                                        <p>Minuman manis alami dari nira pohon siwalan (lontar), rasanya mirip kelapa
                                            muda tapi lebih segar dan khas.</p>
                                    </div>
                                    <div class="item-right">
                                        <span class="item-price">
                                            <span class="price-symbol">Rp</span>
                                            10k</span>
                                        <div class="item-btn">
                                            <a href="#">Order</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="item-wrapper d-flex justify-content-between">
                                    <div class="item-left">
                                        <h5>Es Degan</h5>
                                        <p>Es segar dari air kelapa muda dengan tambahan gula cair, sirup, dan daging
                                            kelapa muda yang lembut — sangat populer di warung dan pantai.</p>
                                    </div>
                                    <div class="item-right">
                                        <span class="item-price">
                                            <span class="price-symbol">Rp</span>
                                            15k</span>
                                        <div class="item-btn">
                                            <a href="#">Order</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="item-wrapper d-flex justify-content-between">
                                    <div class="item-left">
                                        <h5>Bir Pletok</h5>
                                        <p>Minuman tradisional dari betawi, minuman ini memang namanya saja bir tetapi
                                            tidak berbahan alkohol, minuman ini berbahan dari rempah</p>
                                    </div>
                                    <div class="item-right">
                                        <span class="item-price">
                                            <span class="price-symbol">Rp</span>
                                            50k</span>
                                        <div class="item-btn">
                                            <a href="#">Order</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section class="testimonials py-5 my-5">
            <div class="container py-5">
                <div class="row" data-aos="fade-right">
                    <div class="section-title text-center">
                        <h5>Testimonial</h5>
                        <h2 class="display-5 fw-bold">Our Customer Says</h2>
                    </div>
                </div>
                <div class="row">
                    <div class="testimonial-slider-wrapper" data-aos="fade-up">
                        <div class="slider-content pt-4 pb-4 mx-4">
                            <div>
                                <div class="testi-content">
                                    <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Architecto vel ipsa
                                        dolore sunt vitae, culpa, dolor reiciendis facilis sed blanditiis repellat
                                        incidunt impedit iusto? Odio veniam beatae veritatis adipisci a!</p>
                                </div>
                                <div class="testi-info">
                                    <span class="name">Timothy Doe</span>
                                    <span class="position">Customer</span>
                                </div>
                            </div>
                            <div>
                                <div class="testi-content">
                                    <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Architecto vel ipsa
                                        dolore sunt vitae, culpa, dolor reiciendis facilis sed blanditiis repellat
                                        incidunt impedit iusto? Odio veniam beatae veritatis adipisci a!</p>
                                </div>
                                <div class="testi-info">
                                    <span class="name">Sarah Ruiz</span>
                                    <span class="position">Director</span>
                                </div>
                            </div>
                            <div>
                                <div class="testi-content">
                                    <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Architecto vel ipsa
                                        dolore sunt vitae, culpa, dolor reiciendis facilis sed blanditiis repellat
                                        incidunt impedit iusto? Odio veniam beatae veritatis adipisci a!</p>
                                </div>
                                <div class="testi-info">
                                    <span class="name">Tracey Lewis</span>
                                    <span class="position">Designer</span>
                                </div>
                            </div>
                            <div>
                                <div class="testi-content">
                                    <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Architecto vel ipsa
                                        dolore sunt vitae, culpa, dolor reiciendis facilis sed blanditiis repellat
                                        incidunt impedit iusto? Odio veniam beatae veritatis adipisci a!</p>
                                </div>
                                <div class="testi-info">
                                    <span class="name">Jamie Erickson</span>
                                    <span class="position">Manager</span>
                                </div>
                            </div>
                        </div>
                        <div class="slider-nav-wrapper mx-5">
                            <div class="slider-nav">
                                <div class="slider-nav-img active">
                                    <img src="./assets/images/testi-1.jpg" alt="">
                                </div>
                                <div class="slider-nav-img">
                                    <img src="./assets/images/testi-2.jpg" alt="">
                                </div>
                                <div class="slider-nav-img">
                                    <img src="./assets/images/testi-3.jpg" alt="">
                                </div>
                                <div class="slider-nav-img">
                                    <img src="./assets/images/testi-4.jpg" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="our-chefs py-5">
            <div class="container">
                <div class="row" data-aos="fade-right">
                    <div class="section-title text-center">
                        <h5>Meet Our</h5>
                        <h2 class="display-6 fw-bold">Awesome Master Chefs</h2>
                    </div>
                </div>

                <div class="row our-chef-slider-wrapper py-5" data-aos="fade-left">
                    <div class="col-lg-4">
                        <div class="our-chef-slider d-flex flex-column align-items-center gap-4">
                            <img width="200px" src="./assets/images/team-1.png" alt="">
                            <div class="chef-slider-content">
                                <h5 class="text-center d-block">Teresa Doe</h5>
                                <p class="text-center mb-0">Head Chef</p>
                                <div class="d-flex justify-content-center">
                                    <hr class="w-25 my-2">
                                </div>
                                <ul class="list-unstyled d-flex justify-content-center">
                                    <li class="mx-2">
                                        <a href="https://www.facebook.com" target="_blank" class="text-white">
                                            <i class="fab fa-facebook-f"></i>
                                        </a>
                                    </li>
                                    <li class="mx-2">
                                        <a href="https://www.instagram.com" target="_blank" class="text-white">
                                            <i class="fab fa-instagram"></i>
                                        </a>
                                    </li>
                                    <li class="mx-2">
                                        <a href="https://www.twitter.com" target="_blank" class="text-white">
                                            <i class="fab fa-twitter"></i>
                                        </a>
                                    </li>
                                    <li class="mx-2">
                                        <a href="https://www.linkedin.com" target="_blank" class="text-white">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="our-chef-slider d-flex flex-column align-items-center gap-4">
                            <img width="200px" src="./assets/images/team-2.png" alt="">
                            <div class="chef-slider-content">
                                <h5 class="text-center d-block">Teresa Doe</h5>
                                <p class="text-center mb-0">Head Chef</p>
                                <div class="d-flex justify-content-center">
                                    <hr class="w-25 my-2">
                                </div>
                                <ul class="list-unstyled d-flex justify-content-center">
                                    <li class="mx-2">
                                        <a href="https://www.facebook.com" target="_blank" class="text-white">
                                            <i class="fab fa-facebook-f"></i>
                                        </a>
                                    </li>
                                    <li class="mx-2">
                                        <a href="https://www.instagram.com" target="_blank" class="text-white">
                                            <i class="fab fa-instagram"></i>
                                        </a>
                                    </li>
                                    <li class="mx-2">
                                        <a href="https://www.twitter.com" target="_blank" class="text-white">
                                            <i class="fab fa-twitter"></i>
                                        </a>
                                    </li>
                                    <li class="mx-2">
                                        <a href="https://www.linkedin.com" target="_blank" class="text-white">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="our-chef-slider d-flex flex-column align-items-center gap-4">
                            <img width="200px" src="./assets/images/team-3.png" alt="">
                            <div class="chef-slider-content">
                                <h5 class="text-center d-block">Teresa Doe</h5>
                                <p class="text-center mb-0">Head Chef</p>
                                <div class="d-flex justify-content-center">
                                    <hr class="w-25 my-2">
                                </div>
                                <ul class="list-unstyled d-flex justify-content-center">
                                    <li class="mx-2">
                                        <a href="https://www.facebook.com" target="_blank" class="text-white">
                                            <i class="fab fa-facebook-f"></i>
                                        </a>
                                    </li>
                                    <li class="mx-2">
                                        <a href="https://www.instagram.com" target="_blank" class="text-white">
                                            <i class="fab fa-instagram"></i>
                                        </a>
                                    </li>
                                    <li class="mx-2">
                                        <a href="https://www.twitter.com" target="_blank" class="text-white">
                                            <i class="fab fa-twitter"></i>
                                        </a>
                                    </li>
                                    <li class="mx-2">
                                        <a href="https://www.linkedin.com" target="_blank" class="text-white">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="our-chef-slider d-flex flex-column align-items-center gap-4">
                            <img width="200px" src="./assets/images/team-4.png" alt="">
                            <div class="chef-slider-content">
                                <h5 class="text-center d-block">Teresa Doe</h5>
                                <p class="text-center mb-0">Head Chef</p>
                                <div class="d-flex justify-content-center">
                                    <hr class="w-25 my-2">
                                </div>
                                <ul class="list-unstyled d-flex justify-content-center">
                                    <li class="mx-2">
                                        <a href="https://www.facebook.com" target="_blank" class="text-white">
                                            <i class="fab fa-facebook-f"></i>
                                        </a>
                                    </li>
                                    <li class="mx-2">
                                        <a href="https://www.instagram.com" target="_blank" class="text-white">
                                            <i class="fab fa-instagram"></i>
                                        </a>
                                    </li>
                                    <li class="mx-2">
                                        <a href="https://www.twitter.com" target="_blank" class="text-white">
                                            <i class="fab fa-twitter"></i>
                                        </a>
                                    </li>
                                    <li class="mx-2">
                                        <a href="https://www.linkedin.com" target="_blank" class="text-white">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <section class="reservation">
            <img class="d-md-none d-lg-block" src="./assets/images/find-a-table.png" alt="">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-6 py-5 reservation-content px-5" data-aos="fade-right">
                        <div class="reservation-column py-5 px-3">
                            <h2 class="text-center text-white display-6 fw-bold">Make A Reservation</h2>
                            <p class="text-center text-white">You can call us directly at <span>225-88888</span></p>
                            <div class="row mt-5 pt-3">
                                <div class="col-12 col-lg-6">
                                    <div class="input d-flex align-items-center">
                                        <i class="fa fa-phone py-2 px-3"></i>
                                        <input class="form-control bg-transparent border-0 px-3" type="text"
                                            placeholder="Number">
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6 mt-4 mt-lg-0">
                                    <div class="input d-flex align-items-center">
                                        <i class="fa fa-person py-2 px-3"></i>
                                        <select class="form-select bg-transparent border-0" name="" id="">
                                            <option value="">1 Person</option>
                                            <option value="">2 Person</option>
                                            <option value="">3 Person</option>
                                            <option value="">4 Person</option>
                                            <option value="">5 Person</option>
                                            <option value="">6 Person</option>
                                            <option value="">7 Person</option>
                                            <option value="">8 Person</option>
                                            <option value="">9 Person</option>
                                            <option value="">10 Person</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-4">
                                <div class="col-12 col-lg-6">
                                    <div class="input d-flex align-items-center">
                                        <i class="fa fa-calendar py-2 px-3"></i>
                                        <input class="form-control datepicker bg-transparent border-0 px-3" type="date"
                                            placeholder="Number">
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6 mt-4 mt-lg-0">
                                    <div class="input d-flex align-items-center">
                                        <i class="fa fa-clock py-2 px-3"></i>
                                        <select type="text" placeholder="Time"
                                            class="form-select bg-transparent border-0">
                                            <option>7:00 AM</option>
                                            <option>8:00 AM</option>
                                            <option>9:00 AM</option>
                                            <option>10:00 AM</option>
                                            <option>11:00 AM</option>
                                            <option>12:00 AM</option>
                                            <option>1:00 PM</option>
                                            <option>2:00 PM</option>
                                            <option>3:00 PM</option>
                                            <option>4:00 PM</option>
                                            <option>5:00 PM</option>
                                            <option>6:00 PM</option>
                                            <option>7:00 PM</option>
                                            <option>8:00 PM</option>
                                            <option>9:00 PM</option>
                                            <option>10:00 PM</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-center mt-5 pt-3">
                                <div class="book-a-table">
                                    <div class="anim-layer"></div>
                                    <a href="#">Find Table</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 d-none d-md-block reservation-bg" data-aos="fade-left"></div>
                </div>
            </div>
        </section>

        <section class="our-services py-5 my-5">
            <div class="container">
                <div class="row">
                    <div class="section-title text-center" data-aos="fade-right">
                        <h5>Our Service</h5>
                        <h2 class="display-6 fw-bold">What We Focus On</h2>
                    </div>
                </div>
                <div class="row pt-5">
                    <div data-aos="fade-up-right"
                        class="col-sm-12 col-md-6 col-lg-3 d-flex justify-content-center align-items-center flex-column">
                        <div class="icon-box">
                            <i class="fas fa-utensils fa-2x"></i>
                            <span class="number">1</span>
                        </div>
                        <h4>Reservation</h4>
                        <p class="text-center">Lorem ipsum dolor sit amet, tong consecteturto sed eiusmod incididunt
                            utote labore et</p>
                    </div>
                    <div data-aos="fade-down"
                        class="col-sm-12 col-md-6 col-lg-3 d-flex justify-content-center align-items-center flex-column">
                        <div class="icon-box">
                            <i class="fas fa-wine-glass-alt fa-2x"></i>
                            <span class="number">2</span>
                        </div>
                        <h4>Private Event</h4>
                        <p class="text-center">Lorem ipsum dolor sit amet, tong consecteturto sed eiusmod incididunt
                            utote labore et</p>
                    </div>
                    <div data-aos="fade-up"
                        class="col-sm-12 col-md-6 col-lg-3 d-flex justify-content-center align-items-center flex-column">
                        <div class="icon-box">
                            <i class="fas fa-laptop-house fa-2x"></i>
                            <span class="number">3</span>
                        </div>
                        <h4>Online Order</h4>
                        <p class="text-center">Lorem ipsum dolor sit amet, tong consecteturto sed eiusmod incididunt
                            utote labore et</p>
                    </div>
                    <div data-aos="fade-up-left"
                        class="col-sm-12 col-md-6 col-lg-3 d-flex justify-content-center align-items-center flex-column">
                        <div class="icon-box">
                            <i class="fas fa-motorcycle fa-2x"></i>
                            <span class="number">4</span>
                        </div>
                        <h4>Fast Delivery</h4>
                        <p class="text-center">Lorem ipsum dolor sit amet, tong consecteturto sed eiusmod incididunt
                            utote labore et</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="our-gallery pt-5">
            <div class="container-fluid pt-5">
                <div class="row">
                    <div class="section-title text-center" data-aos="fade-right">
                        <h5>Our Gallery</h5>
                        <h2 class="text-white display-6 fw-bold">Fooday Hot Dishes</h2>
                    </div>
                </div>
                <div class="row pt-5">
                    <div class="col-md-3 p-0">
                        <div data-aos="fade-down-right" class="gallery-image gallery-image-one"></div>
                    </div>
                    <div class="col-md-6 p-0">
                        <div class="row m-0">
                            <div class="col-md-8 p-0">
                                <div data-aos="fade-down" class="gallery-image-two"></div>
                            </div>
                            <div class="col-md-4 p-0">
                                <div data-aos="fade-down" class="gallery-image-three"></div>
                            </div>
                        </div>
                        <div class="row m-0">
                            <div class="col-md-4 p-0">
                                <div data-aos="fade-up" class="gallery-image-five"></div>
                            </div>
                            <div class="col-md-8 p-0">
                                <div data-aos="fade-up" class="gallery-image-six"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 p-0">
                        <div data-aos="fade-up-left" class="gallery-image gallery-image-four"></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="our-blog pt-5 my-5">
            <div class="container">
                <div class="row">
                    <div class="section-title text-center" data-aos="fade-right">
                        <h5>Updated from</h5>
                        <h2 class="display-6 fw-bold">Our Featured Blog</h2>
                    </div>
                </div>
                <div class="row pt-5">
                    <div class="col-lg-4 mb-5 mb-lg-0">
                        <div class="card" data-aos="fade-up-right">
                            <div class="blog-info d-flex py-3">
                                <div class="blog-view px-3">
                                    <i class="fas fa-eye"></i>
                                    <span>18</span>
                                </div>
                                <div class="blog-comment px-3">
                                    <i class="fas fa-comment"></i>
                                    <span>18</span>
                                </div>
                                <div class="blog-author">
                                    <p class="mb-0 ps-3">Post By Admin</p>
                                </div>
                            </div>
                            <div class="blog-featured-img">
                                <img class="w-100" src="./assets/images/blog-grid-1.jpg" alt="">
                            </div>
                            <div class="blog-content px-4 pt-5 pb-4 position-relative">
                                <div class="blog-date">
                                    <span class="day">12</span>
                                    <span class="month">Jun</span>
                                </div>
                                <h3 class="blog-title">
                                    <a href="javascript:void(0)">How To Cook The Spicy Chinese Noodle For Cold
                                        Weather</a>
                                </h3>
                                <p class="blog-description">
                                    Lorem ipsum dolor sit amet, consectetur, sed do eiusmod tempor incididunt ut labore
                                    et dolore magna aliqua.
                                </p>
                                <div class="blog-readmore text-end">
                                    <a class="text-black text-decoration-none" href="javascript:void(0)">
                                        Read More
                                        <i class="fa fa-angle-double-right">
                                        </i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 mb-5 mb-lg-0">
                        <div class="card" data-aos="fade-down">
                            <div class="blog-info d-flex py-3">
                                <div class="blog-view px-3">
                                    <i class="fas fa-eye"></i>
                                    <span>18</span>
                                </div>
                                <div class="blog-comment px-3">
                                    <i class="fas fa-comment"></i>
                                    <span>18</span>
                                </div>
                                <div class="blog-author">
                                    <p class="mb-0 ps-3">Post By Admin</p>
                                </div>
                            </div>
                            <div class="blog-featured-img">
                                <img class="w-100" src="./assets/images/blog-grid-1-1.jpg" alt="">
                            </div>
                            <div class="blog-content px-4 pt-5 pb-4 position-relative">
                                <div class="blog-date">
                                    <span class="day">12</span>
                                    <span class="month">Jun</span>
                                </div>
                                <h3 class="blog-title">
                                    <a href="javascript:void(0)">How To Cook The Spicy Chinese Noodle For Cold
                                        Weather</a>
                                </h3>
                                <p class="blog-description">
                                    Lorem ipsum dolor sit amet, consectetur, sed do eiusmod tempor incididunt ut labore
                                    et dolore magna aliqua.
                                </p>
                                <div class="blog-readmore text-end">
                                    <a class="text-black text-decoration-none" href="javascript:void(0)">
                                        Read More
                                        <i class="fa fa-angle-double-right">
                                        </i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 mb-5 mb-lg-0">
                        <div class="card" data-aos="fade-up-left">
                            <div class="blog-info d-flex py-3">
                                <div class="blog-view px-3">
                                    <i class="fas fa-eye"></i>
                                    <span>18</span>
                                </div>
                                <div class="blog-comment px-3">
                                    <i class="fas fa-comment"></i>
                                    <span>18</span>
                                </div>
                                <div class="blog-author">
                                    <p class="mb-0 ps-3">Post By Admin</p>
                                </div>
                            </div>
                            <div class="blog-featured-img">
                                <img class="w-100" src="./assets/images/blog-grid-1-2.jpg" alt="">
                            </div>
                            <div class="blog-content px-4 pt-5 pb-4 position-relative">
                                <div class="blog-date">
                                    <span class="day">12</span>
                                    <span class="month">Jun</span>
                                </div>
                                <h3 class="blog-title">
                                    <a href="javascript:void(0)">How To Cook The Spicy Chinese Noodle For Cold
                                        Weather</a>
                                </h3>
                                <p class="blog-description">
                                    Lorem ipsum dolor sit amet, consectetur, sed do eiusmod tempor incididunt ut labore
                                    et dolore magna aliqua.
                                </p>
                                <div class="blog-readmore text-end">
                                    <a class="text-black text-decoration-none" href="javascript:void(0)">
                                        Read More
                                        <i class="fa fa-angle-double-right">
                                        </i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="row pt-5">

                </div>
            </div>
        </section>

        <section class="subscribe-us pb-5 mb-5">
            <img class="d-none d-lg-block" src="./assets/images/subscribe-us.png" alt="" data-aos="fade-down-right">
            <div class="container">
                <div class="row">
                    <div class="col-lg-2">
                    </div>
                    <div class="col-lg-8 d-flex flex-column flex-md-row align-items-lg-center">
                        <div class="content" data-aos="fade-right">
                            <h5 class="display-6 text-black">Subcribe Us Now</h5>
                            <p>
                                Get more news and delicious dishes everyday from us
                            </p>
                        </div>
                        <div class="subscribe-form d-flex ps-0 ms-0 ps-lg-5 ms-lg-5" data-aos="fade-left">
                            <div class="input-form w-100">
                                <input class="border-0 px-3 w-100" type="email" placeholder="Email">
                            </div>
                            <div class="input-button">
                                <a class="text-decoration-none" href="#">
                                    <i class="fa fa-paper-plane"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>


    <a href="#" id="back-to-top">
        <i class="fa-solid fa-angles-up"></i>
    </a>


    <footer>
        <div class="container">
            <div class="row">
                <div class="footer-content col-xl-8  px-4">
                    <div class="row">
                        <div class="col-lg-6 px-0">
                            <div class="logo" data-aos="fade-down-right">
                                <a href="./index.html">
                                    <i class="fa fa-utensils me-3"></i>
                                    <h1 class="mb-0">Restoran</h1>
                                </a>
                            </div>
                        </div>
                        <div data-aos="fade-down"
                            class="col-lg-6 pt-4 pt-lg-0 d-flex align-items-center justify-content-start justify-content-lg-end">
                            <div class="social-icons d-flex">
                                <ul class="d-flex mb-0 ps-0">
                                    <li class="mx-2"><a class="text-decoration-none text-white" href="#"><i
                                                class="fab fa-facebook"></i></a></li>
                                    <li class="mx-2"><a class="text-decoration-none text-white" href="#"><i
                                                class="fab fa-twitter"></i></a></li>
                                    <li class="mx-2"><a class="text-decoration-none text-white" href="#"><i
                                                class="fab fa-pinterest"></i></a></li>
                                    <li class="mx-2"><a class="text-decoration-none text-white" href="#"><i
                                                class="fab fa-google-plus"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="row pt-5 content-desc" data-aos="fade-right">
                        <p class="px-0">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor
                            incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud
                            exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat Duis aute irure dolor.
                        </p>
                    </div>
                    <div class="row" data-aos="fade-right">
                        <div class="d-flex flex-column flex-lg-row px-0 justify-content-between">
                            <div class="location d-flex align-items-center pe-2 py-3">
                                <i class="fa-solid fa-location-dot text-white fa-2x border-bottom pb-2"></i>
                                <div class="ps-3">
                                    <p class="mb-0">
                                        157 White Oak Drive Kansas City <br>
                                        689 Lynn Street South Boston
                                    </p>
                                </div>
                            </div>
                            <div class="location d-flex align-items-center pe-2 py-3">
                                <i class="fa-solid fa-mobile text-white fa-2x border-bottom pb-2"></i>
                                <div class="ps-3">
                                    <p class="mb-0">
                                        (617)-276-8031 <br>
                                        (617)-276-8031
                                    </p>
                                </div>
                            </div>
                            <div class="location d-flex align-items-center pe-2 py-3">
                                <i class="fa-solid fa-envelope text-white fa-2x border-bottom pb-2"></i>
                                <div class="ps-3">
                                    <p class="mb-0">
                                        admin@fooday.com <br>
                                        support@fooday.com
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4">
                    <div class="reservation-box" data-aos="fade-down-left">
                        <div class="reservation-wrapper">
                            <h2>Open Hour</h2>
                            <div class="reservation-date-time">
                                <p>Tuesday: .......................... 7AM - 9PM</p>
                                <p>Wednesday: ..................... 7AM - 9PM</p>
                                <p>Thursday: ......................... 7AM - 9PM</p>
                                <p>Friday: ............................... 7AM - 9PM</p>
                                <p>Saturday: ........................... 7AM - 9PM</p>
                                <p>Sunday: ............................. 7AM - 9PM</p>
                                <p>Monday: ............................. Close</p>
                            </div>
                            <h2 class="pb-2">Reservation Numbers</h2>
                            <h3>(617)-276-8031</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <p class="text-center pt-4 mt-3 pt-lg-0">&copy; <span id="copyrightCurrentYear"></span> <b>
                        Restoran.</b> All rights reserved. Design by <a class="fw-bold author-name">Kelompok 4</a></p>
            </div>
        </div>
    </footer>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script type="text/javascript" src="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous">
    </script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script src="./assets/js/script.js"></script>
</body>

</html>