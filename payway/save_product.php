<?php
session_start();
require 'con_db.php';

// ---- AUTH ----
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    header("Location: login.php"); exit;
}

// ---- รับค่า ----
$name   = trim($_POST['product_name']  ?? '');
$price  = (float)($_POST['product_price'] ?? 0);
$stock  = (int)($_POST['product_stock'] ?? 0);
$detail = trim($_POST['product_detail'] ?? '');
$imagePath = null;

// ---- สร้าง/อัปเดตโครงสร้างตาราง (กันพัง) ----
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

// ---- ตรวจข้อมูลเบื้องต้น ----
if ($name === '' || $price < 0 || $stock < 0) {
    echo "<script>alert('ข้อมูลไม่ถูกต้อง'); history.back();</script>"; exit;
}

// ---- จัดการอัปโหลดรูป (ถ้ามี) ----
if (!empty($_FILES['product_image']['name'])) {
    $f = $_FILES['product_image'];
    if ($f['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg','jpeg','png','webp','gif'];
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            echo "<script>alert('อนุญาตเฉพาะไฟล์รูป JPG/PNG/WebP/GIF'); history.back();</script>"; exit;
        }
        if ($f['size'] > 5 * 1024 * 1024) { // 5MB
            echo "<script>alert('ไฟล์ใหญ่เกิน 5MB'); history.back();</script>"; exit;
        }

        $uploadDir = __DIR__ . '/uploads';
        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0777, true);
        }
        $newName = 'p_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $destAbs = $uploadDir . '/' . $newName;
        if (move_uploaded_file($f['tmp_name'], $destAbs)) {
            $imagePath = 'uploads/' . $newName; // เก็บแบบ relative path
        } else {
            echo "<script>alert('อัปโหลดรูปไม่สำเร็จ'); history.back();</script>"; exit;
        }
    } elseif ($f['error'] !== UPLOAD_ERR_NO_FILE) {
        echo "<script>alert('เกิดข้อผิดพลาดในการอัปโหลดรูป'); history.back();</script>"; exit;
    }
}

// ---- บันทึกลงฐานข้อมูล ----
$stmt = $conn->prepare("INSERT INTO product (product_name, product_price, product_detail, product_stock, product_image) VALUES (?,?,?,?,?)");
$stmt->bind_param("sdsis", $name, $price, $detail, $stock, $imagePath);
$ok = $stmt->execute();
$stmt->close();

if ($ok) {
    header("Location: show_product.php?msg=added"); exit;
} else {
    echo "<script>alert('บันทึกสินค้าไม่สำเร็จ'); history.back();</script>"; exit;
}
