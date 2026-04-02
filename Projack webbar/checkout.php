<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/checkout.css">
    <link rel="stylesheet" href="css/style.css">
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
    
    <div class="checkout-container">
    <div class="checkout-card">
        <h2>ຊຳລະເງິນ</h2>
        
        <div id="order-summary" class="order-summary">
            </div>

        <hr>

        <div class="payment-qr">
            <p>ສະແກນຄິວອາໂຄດເພື່ອໂອນເງິນ</p>
            <img src="img/64251575-ae98-47db-8e35-437a4cef6be0.jpg" alt="QR Payment" class="qr-img">
            <p class="bank-name">ທະນາຄານການຄ້າຕ່າງປະເທດລາວ (BCEL)</p>
        </div>

        <form id="paymentForm" action="save_order.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="product_name" id="input_pname">
            <input type="hidden" name="product_price" id="input_pprice">
            
            <div class="input-group">
                <label>ຊື່ລູກຄ້າ:</label>
                <input type="text" name="customer_name" required placeholder="ຊື່ ແລະ ນາມສະກຸນ">
            </div>
            <div class="input-group">
                <label>ເບີໂທລະສັບ:</label>
                <input type="tel" name="customer_phone" required placeholder="020 xxxx xxxx">
            </div>
            <div class="input-group">
                <label>ທີ່ຢູ່ຈັດສົ່ງ:</label>
                <textarea name="address" required placeholder="ບ້ານ, ເມືອງ, ແຂວງ..."></textarea>
            </div>
            <div class="input-group">
                <label>ວັນທີຊຳລະ:</label>
                <input type="date" name="payment_date" required id="currentDate">
            </div>
            <div class="input-group">
    <label>ສົ່ງຮູບສະລິບການໂອນ:</label>
    <div class="file-upload-wrapper">
        <i class="fas fa-cloud-upload-alt"></i>
        <span class="file-upload-text" id="fileName">ກົດບ່ອນນີ້ເພື່ອເລືອກຮູບສະລິບ</span>
        <input type="file" name="slip_image" accept="image/*" required onchange="displayFileName(this)">
    </div>
</div>

            <button type="submit" class="btn-confirm">ຢືນຢັນການຊຳລະ</button>
        </form>
    </div>
</div>

<script src="js/checkout.js"></script>
<script src="js/script.js"></script>

</body>
</html>