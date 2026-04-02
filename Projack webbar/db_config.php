<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "supershop_db";

$conn = new mysqli($host, $user, $pass, $dbname);

// ກວດສອບການເຊື່ອມຕໍ່
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ຕັ້ງຄ່າໃຫ້ຮອງຮັບພາສາລາວ
$conn->set_charset("utf8");
?>