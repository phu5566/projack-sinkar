<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - QuizMaster</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/search.css">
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
            <li><a href="cart.php">ກະຕ່າ</a></li>
            <li><a href="history.php">ປະຫວັດການຊື້</a></li>
        </ul>

        <div class="menu-toggle" id="mobile-menu">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </div>
    </div>
</nav>

<div class="search-section">
    <div class="search-container">
        <form action="products.php" method="GET" class="search-form">
            <div class="search-input-group">
                <i class="fa fa-search search-icon"></i>
                <input type="text" name="query" placeholder="ຄົ້ນຫາສິນຄ້າທີ່ເຈົ້າຕ້ອງການ..." id="searchInput">
                <button type="submit" class="search-btn">ຄົ້ນຫາ</button>
            </div>
        </form>
        
        <div id="searchSuggestions" class="suggestions-box"></div>
    </div>
</div>

<div class="product-section">
    <h2 class="section-title">ລາຍການສິນຄ້າທັງໝົດ</h2>
    
    <div class="product-grid" id="productGrid">
        <div class="product-card" data-name="iPhone 15 Pro">
            <div class="product-img">
                <img src="https://cdn.siamphone.com/spec/apple/images/iphone_15_pro_max/1694682136_09-apple-iphone-15-pro-max.jpg" alt="product">
            </div>
            <div class="product-detail">
                <h3 class="product-name">iPhone 15 Pro Max</h3>
                <p class="product-desc">ຫນ້າຈໍ 6.7 ນິ້ວ, ຊິບ A17 Pro, ກ້ອງ 48MP...</p>
                <div class="product-price">25,000,000 KIP</div>
               <button class="buy-btn" onclick="addToCart('iPhone 15 Pro Max', 25000000, 'iphone15.jpg')">
    ສັ່ງຊື້ເລີຍ
</button>
            </div>
        </div>

        <div class="product-card" data-name="Samsung S24 Ultra">
            <div class="product-img">
                <img src="https://cdn.siamphone.com/spec/samsung/images/galaxy_s24_ultra/1705583249_02-samsung-galaxy-s24-ultra.jpg" alt="product">
            </div>
            <div class="product-detail">
                <h3 class="product-name">Samsung S24 Ultra</h3>
                <p class="product-desc">AI Smartphone, ປາກກາ S-Pen, ກ້ອງ 200MP...</p>
                <div class="product-price">22,500,000 KIP</div>
                <button class="buy-btn" onclick="addToCart('Samsung S24 Ultra', 22500000, 's24.jpg')">
    ສັ່ງຊື້ເລີຍ
</button>
            </div>
        </div>

        
        </div>
</div>

<div class="product-section">
    <h2 class="section-title">ແບັກເກີລີ້</h2>

     <div class="product-grid" id="productGrid">
     <div class="product-card" data-name="Samsung S24 Ultra">
            <div class="product-img">
                <img src="https://cdn.siamphone.com/spec/samsung/images/galaxy_s24_ultra/1705583249_02-samsung-galaxy-s24-ultra.jpg" alt="product">
            </div>
            <div class="product-detail">
                <h3 class="product-name">Samsung S24 Ultra</h3>
                <p class="product-desc">AI Smartphone, ປາກກາ S-Pen, ກ້ອງ 200MP...</p>
                <div class="product-price">22,500,000 KIP</div>
                <button class="buy-btn">ສັ່ງຊື້ເລີຍ</button>
            </div>
        </div>

       </div>
</div>


<script src="js/script.js"></script>
<script src="js/search.js"></script>
</body>
</html>