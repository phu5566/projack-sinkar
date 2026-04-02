<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - QuizMaster</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/slider.css">
</head>
<body>
    <nav class="navbar">
    <div class="nav-container">
        <div class="logo">
            SPR<span>Shop</span>
        </div>

        <ul class="nav-menu" id="nav-menu">
            <li><a href="index.php" class="active">ໜ້າຫຼັກ</a></li>
            <li><a href="products.php">ສິນຄ້າ</a></li>
            <li>
    <a href="cart.php" class="cart-link">
        ກະຕ່າ <span id="cart-count" class="badge">0</span>
    </a>
</li>
            <li><a href="history.php">ປະຫວັດການຊື້</a></li>
        </ul>

        <div class="menu-toggle" id="mobile-menu">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </div>
    </div>
</nav>

<div class="slideshow-container">
    <div class="mySlides fade">
        <img src="https://i.ytimg.com/vi/MewiZ7VPSck/hq720.jpg?sqp=-oaymwEhCK4FEIIDSFryq4qpAxMIARUAAAAAGAElAADIQj0AgKJD&rs=AOn4CLDsHXjUYWjjj8ErEPD6bSUtNM-_CA" class="slide-image" alt="Slide 1">
        <div class="text">ຊື້ສິນຄ້າມື້ນີ້ ຮັບສ່ວນຫຼຸດ 50%!</div>
    </div>

    <div class="mySlides fade">
        <img src="https://th-live-01.slatic.net/p/08e78f457327eba2bdbccff18654373f.jpg" class="slide-image" alt="Slide 2">
        <div class="text">ສິນຄ້າມີຄຸນນະພາບ ສົ່ງໄວເຖິງມື!</div>
    </div>

    <div class="mySlides fade">
        <img src="https://anousith.express/assets/imgs/about.png" class="slide-image" alt="Slide 3">
        <div class="text">ສະມາຊິກໃໝ່ ຮັບຄູປອງຟຣີ!</div>
    </div>

    <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
    <a class="next" onclick="plusSlides(1)">&#10095;</a>
</div>

<div class="dots-container">
    <span class="dot" onclick="currentSlide(1)"></span>
    <span class="dot" onclick="currentSlide(2)"></span>
    <span class="dot" onclick="currentSlide(3)"></span>
</div>

<section class="new-arrivals">
    <h2 class="section-title">ສິນຄ້າມາໃໝ່ <span>(New Arrivals)</span></h2>
    <div class="product-carousel-wrapper">
        <div class="product-carousel" id="productCarousel">
            <div class="product-card-show">
                <div class="badge">New</div>
                <img src="img/GD052592_3_37d4a17d-18db-4dac-ae3a-6c525a0639c2_1024x.webp" alt="Product 1">
                <h3>ຊື່ສິນຄ້າມາໃໝ່ 1</h3>
                <p class="price">150,000 KIP</p>
            </div>
            <div class="product-card-show">
                <div class="badge">New</div>
                <img src="img/LCDiP__11.webp" alt="Product 2">
                <h3>ຊື່ສິນຄ້າມາໃໝ່ 2</h3>
                <p class="price">280,000 KIP</p>
            </div>
            <div class="product-card-show">
                <div class="badge">New</div>
                <img src="img/products_2FHRT-016127103_2FHRT-016127103_1733722679770_530x@2x.webp" alt="Product 3">
                <h3>ຊື່ສິນຄ້າມາໃໝ່ 3</h3>
                <p class="price">95,000 KIP</p>
            </div>
            <div class="product-card-show">
                <div class="badge">New</div>
                <img src="img/2000007803978_1-20230424142632-.webp" alt="Product 4">
                <h3>ຊື່ສິນຄ້າມາໃໝ່ 4</h3>
                <p class="price">450,000 KIP</p>
            </div>
            </div>
    </div>
</section>

<section class="featured-section">
    <div class="featured-slider" id="featuredSlider">
        <div class="featured-item active">
            <div class="featured-image">
                <img src="https://th-live.slatic.net/p/e86a495d948800a56646f349686bc45f.jpg" alt="Product 1">
            </div>
            <div class="featured-info">
                <span class="tag">ສິນຄ້າແນະນຳ</span>
                <h1>Super Power Bank 50,000mAh</h1>
                <p class="description">ແບັດເຕີຣີສຳຮອງຄວາມຈຸສູງ ຮອງຮັບການຊາດໄວ Fast Charge 65W ສາມາດຊາດ Laptop ແລະ ມືຖືໄດ້ພ້ອມກັນ ດີໄຊທັນສະໄໝ ພົກພາງ່າຍ.</p>
                <div class="price-tag">ລາຄາ: <span>450,000 KIP</span></div>
                <button class="btn-more">ເບິ່ງລາຍລະອຽດຕື່ມ</button>
            </div>
        </div>

        <div class="featured-item">
            <div class="featured-image">
                <img src="https://down-th.img.susercontent.com/file/cn-11134207-7r98o-lvba6xynij75ea" alt="Product 2">
            </div>
            <div class="featured-info">
                <span class="tag">ສິນຄ້າຍອດຮິດ</span>
                <h1>Wireless Headphones Pro</h1>
                <p class="description">ຫູຟັງໄຮ້ສາຍລະບົບຕັດສຽງລົບກວນ ANC ໃຫ້ສຽງເບສທີ່ແໜ້ນ ແລະ ຄົມຊັດ ແບັດເຕີຣີໃຊ້ງານໄດ້ດົນເຖິງ 40 ຊົ່ວໂມງ ຕໍ່ເນື່ອງ.</p>
                <div class="price-tag">ລາຄາ: <span>1,200,000 KIP</span></div>
                <button class="btn-more">ເບິ່ງລາຍລະອຽດຕື່ມ</button>
            </div>
        </div>
    </div>
</section>

<footer class="footer">
    <div class="footer-container">
        <div class="footer-col">
            <h2 class="footer-logo">SUPARU<span>SHOP</span></h2>
            <p>ພວກເຮົາຄືຜູ້ນຳເຂົ້າ ແລະ ຈຳໜ່າຍສິນຄ້າໄອທີ ແລະ ອຸປະກອນເສີມທີ່ມີຄຸນນະພາບສູງ ສົ່ງໄວ ທົ່ວປະເທດລາວ.</p>
            <div class="social-links">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-whatsapp"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-tiktok"></i></a>
            </div>
        </div>

        <div class="footer-col">
            <h3>ເມນູຫຼັກ</h3>
            <ul>
                <li><a href="index.php">ໜ້າຫຼັກ</a></li>
                <li><a href="products.php">ສິນຄ້າທັງໝົດ</a></li>
                <li><a href="orders.php">ປະຫວັດການຊື້</a></li>
                <li><a href="about.php">ກ່ຽວກັບພວກເຮົາ</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>ການຊ່ວຍເຫຼືອ</h3>
            <ul>
                <li><a href="#">ວິທີການສັ່ງຊື້</a></li>
                <li><a href="#">ການຊຳລະເງິນ</a></li>
                <li><a href="#">ການສົ່ງສິນຄ້າ</a></li>
                <li><a href="#">ນະໂຍບາຍການຄືນສິນຄ້າ</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>ຕິດຕໍ່ພວກເຮົາ</h3>
            <div class="contact-info">
                <p><i class="fas fa-map-marker-alt"></i> ບ້ານ ສີຫອມ, ເມືອງ ຈັນທະບູລີ, ນະຄອນຫຼວງວຽງຈັນ</p>
                <p><i class="fas fa-phone"></i> +856 20 55XX XXXX</p>
                <p><i class="fas fa-envelope"></i> support@suparushop.com</p>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; 2026 SUPARU SHOP. All Rights Reserved. | Developed by Your Name</p>
    </div>
</footer>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">


<script src="js/script.js"></script>
<script src="js/slider.js"></script>

</body>
</html>