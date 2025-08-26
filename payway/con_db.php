<?php
// ---- MYSQL CONNECTION (payway) ----
$host = "localhost";
$user = "root";      // เปลี่ยนตามเครื่องคุณ
$pass = "";          // เปลี่ยนตามเครื่องคุณ
$db   = "payway";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("เชื่อมต่อฐานข้อมูลล้มเหลว: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
