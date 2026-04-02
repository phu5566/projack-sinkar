<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPR SHOP</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/cart.css">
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

<div class="cart-page-container">
    <div class="cart-card">
        <h2 class="cart-title">ຢືນຢັນລາຍການສັ່ງຊື້</h2>
        
        <div class="cart-item-detail">
            <div class="item-image">
                <img src="https://cdn.siamphone.com/spec/apple/images/iphone_15_pro_max/1694682136_09-apple-iphone-15-pro-max.jpg" id="cartProductImg" alt="Product">
            </div>

            <div class="item-info">
                <h3 id="cartProductName">iPhone 15 Pro Max</h3>
                <p class="item-price-label">ລາຄາ: <span id="cartProductPrice">25,000,000</span> KIP</p>
                
                <div class="color-selection">
                    <p>ເລືອກສີທີ່ທ່ານຕ້ອງການ:</p>
                    <div class="color-options">
                        <label class="color-radio">
                            <input type="radio" name="product_color" value="Natural Titanium" checked>
                            <span class="checkmark color-1"></span>
                        </label>
                        <label class="color-radio">
                            <input type="radio" name="product_color" value="Blue Titanium">
                            <span class="checkmark color-2"></span>
                        </label>
                        <label class="color-radio">
                            <input type="radio" name="product_color" value="White Titanium">
                            <span class="checkmark color-3"></span>
                        </label>
                        <label class="color-radio">
                            <input type="radio" name="product_color" value="Black Titanium">
                            <span class="checkmark color-4"></span>
                        </label>
                        <label class="color-radio">
                            <input type="radio" name="product_color" value="Space Gray">
                            <span class="checkmark color-5"></span>
                        </label>
                    </div>
                    <p id="selectedColorName">ສີທີ່ເລືອກ: <span>Natural Titanium</span></p>
                </div>
            </div>
        </div>

        <div class="cart-actions">
            <button class="btn-cancel" onclick="window.history.back()">ຍົກເລີກ</button>
            <button id="checkoutBtn" class="btn-checkout">ຊຳລະເງິນ</button>
        </div>
    </div>
</div>




<script src="js/script.js"></script>
<script src="js/cart.js"></script>
</body>
</html>