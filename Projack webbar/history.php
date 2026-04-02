<?php 
// ເຊື່ອມຕໍ່ຖານຂໍ້ມູນ
include 'db_config.php'; 
?>

<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ປະຫວັດການຊື້ - SPR Shop</title>
    <link rel="stylesheet" href="css/history.css">
    <link rel="stylesheet" href="css/style.css"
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

<div class="container">
    <h2 class="title">📦 ປະຫວັດການຊື້ຂອງຂ້ອຍ</h2>

    <div class="history-list">
        <?php
        // ດຶງຂໍ້ມູນລຽງຈາກໄອດີລ່າສຸດຂຶ້ນກ່ອນ
        $sql = "SELECT * FROM orders ORDER BY id DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                ?>
                <div class="order-card">
                    <div class="order-header">
                        <span class="order-id">ໃບສັ່ງຊື້ #<?php echo $row['id']; ?></span>
                        <span class="status-badge <?php echo ($row['status'] == 'ກຳລັງສົ່ງ') ? 'shipping' : 'success'; ?>">
                            <?php echo $row['status']; ?>
                        </span>
                    </div>
                    
                    <div class="order-body">
                        <div class="product-info">
                            <h4><?php echo $row['product_name']; ?></h4>
                            <p class="price"><?php echo number_format($row['price']); ?> KIP</p>
                            <p class="date">ວັນທີ: <?php echo $row['payment_date']; ?></p>
                        </div>
                    </div>

                    <div class="order-footer">
                        <p><strong>ຈັດສົ່ງໄປທີ່:</strong> <?php echo $row['customer_name']; ?> (<?php echo $row['phone']; ?>)</p>
                        <p class="address"><?php echo $row['address']; ?></p>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<div class='no-data'>ຍັງບໍ່ມີປະຫວັດການສັ່ງຊື້</div>";
        }
        ?>
    </div>
</div>


<script src="js/script.js"></script>
</body>
</html>