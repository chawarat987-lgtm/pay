<?php
session_start();
require 'con_db.php';

// ---- AUTH ----
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    header("Location: login.php"); exit;
}

// ---- LOGOUT ----
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header("Location: login.php"); exit;
}

// ---- CREATE TABLE ----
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

// ---- DELETE ----
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
        $q = $conn->prepare("SELECT product_image FROM product WHERE product_id=?");
        $q->bind_param("i", $id);
        $q->execute();
        $imgRow = $q->get_result()->fetch_assoc();
        $q->close();

        $stmt = $conn->prepare("DELETE FROM product WHERE product_id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute(); 
        $stmt->close();

        if (!empty($imgRow['product_image'])) {
            $abs = __DIR__ . '/' . $imgRow['product_image'];
            if (is_file($abs)) { @unlink($abs); }
        }
    }
    header("Location: show_product.php?msg=deleted"); exit;
}

// ---- EDIT ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form'] ?? '') === 'edit') {
    $id     = (int)($_POST['product_id'] ?? 0);
    $name   = trim($_POST['product_name'] ?? '');
    $price  = (float)($_POST['product_price'] ?? 0);
    $stock  = (int)($_POST['product_stock'] ?? 0);
    $detail = trim($_POST['product_detail'] ?? '');

    if ($id > 0 && $name !== '') {
        $q = $conn->prepare("SELECT product_image FROM product WHERE product_id=?");
        $q->bind_param("i", $id);
        $q->execute();
        $old = $q->get_result()->fetch_assoc();
        $q->close();
        $imagePath = $old['product_image'] ?? null;

        if (!empty($_FILES['product_image']['name'])) {
            $f = $_FILES['product_image'];
            if ($f['error'] === UPLOAD_ERR_OK) {
                $allowed = ['jpg','jpeg','png','webp','gif'];
                $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
                if (!in_array($ext, $allowed)) { echo "<script>alert('ไฟล์รูปไม่ถูกต้อง'); history.back();</script>"; exit; }
                if ($f['size'] > 5 * 1024 * 1024) { echo "<script>alert('ไฟล์ใหญ่เกิน 5MB'); history.back();</script>"; exit; }

                $uploadDir = __DIR__ . '/uploads';
                if (!is_dir($uploadDir)) { @mkdir($uploadDir, 0777, true); }
                $newName = 'p_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                $destAbs = $uploadDir . '/' . $newName;
                if (move_uploaded_file($f['tmp_name'], $destAbs)) {
                    if (!empty($imagePath) && is_file(__DIR__ . '/' . $imagePath)) {
                        @unlink(__DIR__ . '/' . $imagePath);
                    }
                    $imagePath = 'uploads/' . $newName;
                } else {
                    echo "<script>alert('อัปโหลดรูปไม่สำเร็จ'); history.back();</script>"; exit;
                }
            } elseif ($f['error'] !== UPLOAD_ERR_NO_FILE) {
                echo "<script>alert('เกิดข้อผิดพลาดในการอัปโหลดรูป'); history.back();</script>"; exit;
            }
        }

        $stmt = $conn->prepare("UPDATE product SET product_name=?, product_price=?, product_detail=?, product_stock=?, product_image=? WHERE product_id=?");
        $stmt->bind_param("sdsisi", $name, $price, $detail, $stock, $imagePath, $id);
        $stmt->execute(); 
        $stmt->close();
    }
    header("Location: show_product.php?msg=updated"); exit;
}

// ---- LOAD DATA ----
$list = $conn->query("SELECT * FROM product ORDER BY product_id DESC");

// ---- ถ้าแก้ไขโหลดสินค้าเดียว ----
$editItem = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
        $res = $conn->prepare("SELECT * FROM product WHERE product_id=? LIMIT 1");
        $res->bind_param("i", $id);
        $res->execute();
        $editItem = $res->get_result()->fetch_assoc();
        $res->close();
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>จัดการสินค้า | Payway</title>
  <link rel="stylesheet" href="style.css?v=3">
</head>
<body>
  <div class="page">
    <div class="header">
      <div>
        <div class="title">จัดการสินค้า</div>
        <div class="sub">สวัสดี, <?= htmlspecialchars($_SESSION['user_fullname'] ?? 'Admin'); ?> • สิทธิ์: Admin</div>
      </div>
      <div class="nav">
        <a href="add_product.php">เพิ่มสินค้าใหม่</a>
        <a href="form_user.php">สมัครสมาชิกเพิ่ม</a>
        <a href="login.php">เข้าสู่ระบบ</a>
        <a href="show_product.php?action=logout" class="btn-danger">ออกจากระบบ</a>
      </div>
    </div>

    <div class="container" style="margin-bottom:16px;">
      <?php if ($editItem): ?>
        <div class="title" style="font-size:22px; margin-bottom:12px;">แก้ไขสินค้า #<?= (int)$editItem['product_id']; ?></div>
        <form method="POST" class="grid" enctype="multipart/form-data">
          <input type="hidden" name="form" value="edit">
          <input type="hidden" name="product_id" value="<?= (int)$editItem['product_id']; ?>">

          <label>ชื่อสินค้า</label>
          <input type="text" name="product_name" value="<?= htmlspecialchars($editItem['product_name']); ?>" required>

          <div class="grid grid-2">
            <div>
              <label>ราคา</label>
              <input type="number" step="0.01" name="product_price" value="<?= htmlspecialchars($editItem['product_price']); ?>" required>
            </div>
            <div>
              <label>สต็อก</label>
              <input type="number" step="1" min="0" name="product_stock" value="<?= (int)$editItem['product_stock']; ?>" required>
            </div>
          </div>

          <label>รายละเอียด</label>
          <textarea name="product_detail" placeholder="รายละเอียดสินค้า..."><?= htmlspecialchars($editItem['product_detail']); ?></textarea>

          <label>รูปภาพ (อัปโหลดใหม่เพื่อแทนที่)</label>
          <input type="file" name="product_image" accept="image/*">
          <?php if (!empty($editItem['product_image'])): ?>
            <div class="helper">รูปปัจจุบัน: <a href="<?= htmlspecialchars($editItem['product_image']); ?>" target="_blank">ดูภาพ</a></div>
          <?php endif; ?>

          <div>
            <button class="btn" type="submit">บันทึกการแก้ไข</button>
            <a class="btn btn-muted" href="show_product.php">ยกเลิก</a>
          </div>
        </form>
      <?php else: ?>
        <div class="title" style="font-size:18px;">คลิก “เพิ่มสินค้าใหม่” มุมบนขวาเพื่อเพิ่มสินค้า</div>
      <?php endif; ?>
    </div>

    <div class="card">
      <div class="title" style="font-size:22px; margin-bottom:12px;">รายการสินค้า</div>
      <table class="table">
        <thead>
          <tr>
            <th style="width:70px;">รหัส</th>
            <th style="width:110px;">รูป</th>
            <th>ชื่อสินค้า</th>
            <th style="width:140px;">ราคา (บาท)</th>
            <th style="width:100px;">สต็อก</th>
            <th>รายละเอียด</th>
            <th style="width:200px;">เครื่องมือ</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = $list->fetch_assoc()): ?>
            <tr>
              <td><?= (int)$row['product_id']; ?></td>
              <td>
                <?php if (!empty($row['product_image']) && is_file(__DIR__ . '/' . $row['product_image'])): ?>
                  <img class="thumb" src="<?= htmlspecialchars($row['product_image']); ?>" alt="" />
                <?php else: ?>
                  <span class="helper">—</span>
                <?php endif; ?>
              </td>
              <td><?= htmlspecialchars($row['product_name']); ?></td>
              <td><?= number_format((float)$row['product_price'], 2); ?></td>
              <td><?= (int)$row['product_stock']; ?></td>
              <td><?= nl2br(htmlspecialchars($row['product_detail'])); ?></td>
              <td>
               <a class="btn btn-edit" href="show_product.php?action=edit&id=<?= (int)$row['product_id']; ?>">แก้ไข</a>


                <a class="btn btn-danger" href="show_product.php?action=delete&id=<?= (int)$row['product_id']; ?>" onclick="return confirm('ลบสินค้านี้หรือไม่?')">ลบ</a>
              </td>
            </tr>
          <?php endwhile; ?>
          <?php if ($list->num_rows === 0): ?>
            <tr><td colspan="7" style="text-align:center;color:#555;">ยังไม่มีสินค้า</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="footer-note">© Payway • Product Management</div>
  </div>
</body>
</html>
