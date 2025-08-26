<?php
session_start();
require 'con_db.php';

// ---- AUTH ----
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    header("Location: login.php"); exit;
}

// ---- สร้าง/อัปเดตโครงสร้างตารางให้รองรับ stock + image ----
$conn->query("
CREATE TABLE IF NOT EXISTS product (
  product_id INT AUTO_INCREMENT PRIMARY KEY,
  product_name VARCHAR(120) NOT NULL,
  product_price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  product_detail TEXT,
  product_stock INT NOT NULL DEFAULT 0,
  product_image VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");
$conn->query("ALTER TABLE product ADD COLUMN IF NOT EXISTS product_stock INT NOT NULL DEFAULT 0");
$conn->query("ALTER TABLE product ADD COLUMN IF NOT EXISTS product_image VARCHAR(255) NULL");

?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>เพิ่มสินค้า | Payway</title>
  <link rel="stylesheet" href="style.css?v=2">
</head>
<body>
  <div class="page">
    <div class="header">
      <div>
        <div class="title">เพิ่มสินค้าใหม่</div>
        <div class="sub">กรอกข้อมูลสินค้า แล้วอัปโหลดรูปได้เลย</div>
      </div>
      <div class="nav">
        <a href="show_product.php">กลับไปหน้ารายการ</a>
      </div>
    </div>

    <div class="container">
      <form action="save_product.php" method="POST" enctype="multipart/form-data" class="grid">
        <label>ชื่อสินค้า</label>
        <input type="text" name="product_name" required placeholder="ชื่อสินค้า">

        <div class="grid grid-2">
          <div>
            <label>ราคา (บาท)</label>
            <input type="number" step="0.01" min="0" name="product_price" required placeholder="เช่น 199.00">
          </div>
          <div>
            <label>สต็อก (จำนวนคงเหลือ)</label>
            <input type="number" step="1" min="0" name="product_stock" required placeholder="เช่น 10">
          </div>
        </div>

        <label>รายละเอียด</label>
        <textarea name="product_detail" placeholder="รายละเอียดสินค้า..."></textarea>

        <label>รูปภาพสินค้า (JPG/PNG/WebP/GIF ไม่เกิน 5MB)</label>
        <input type="file" name="product_image" accept="image/*">

        <button class="btn" type="submit">บันทึกสินค้า</button>
      </form>
    </div>

    <div class="footer-note">© Payway • Add Product</div>
  </div>
</body>
</html>
