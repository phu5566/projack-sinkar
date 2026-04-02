<?php
// 1. ເຊື່ອມຕໍ່ຖານຂໍ້ມູນ
include 'db_config.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 2. ຮັບຄ່າຈາກ Form
    $p_name = $_POST['product_name'];
    $p_price = $_POST['product_price'];
    $c_name = $_POST['customer_name'];
    $c_phone = $_POST['customer_phone'];
    $address = $_POST['address'];
    $p_date = $_POST['payment_date'];
    $status = "ກຳລັງສົ່ງ"; // ສະຖານະເລີ່ມຕົ້ນ

    // 3. ຈັດການຮູບສະລິບ
    $filename = time() . "_" . $_FILES["slip_image"]["name"]; // ຕັ້ງຊື່ໃໝ່ກັນຊື່ຊໍ້າ
    move_uploaded_file($_FILES["slip_image"]["tmp_name"], "uploads/" . $filename);

    // 4. ຂຽນຄຳສັ່ງ SQL ບັນທຶກຂໍ້ມູນ
    $sql = "INSERT INTO orders (product_name, price, customer_name, phone, address, slip_img, payment_date, status) 
            VALUES ('$p_name', '$p_price', '$c_name', '$c_phone', '$address', '$filename', '$p_date', '$status')";

    if ($conn->query($sql) === TRUE) {
        // 5. ຖ້າສຳເລັດ ໃຫ້ໃຊ້ JavaScript ລຶບ Cart ໃນ Browser ແລະ ເດັ່ງໄປໜ້າ History
        echo "<script>
                localStorage.removeItem('cart'); 
                alert('ຢືນຢັນການຊຳລະສຳເລັດ!');
                window.location.href = 'history.php';
              </script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>