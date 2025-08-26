<?php
session_start();
require 'con_db.php';

// หากล็อกอินแล้ว
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_role'] === 'admin') { header("Location: show_product.php"); exit; }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = trim($_POST['password'] ?? '');

    $stmt = $conn->prepare("SELECT user_id, user_password, user_role, user_fullname FROM user WHERE user_username = ? LIMIT 1");
    $stmt->bind_param("s", $u);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {
        if (password_verify($p, $row['user_password'])) {
            $_SESSION['user_id'] = (int)$row['user_id'];
            $_SESSION['user_role'] = $row['user_role'];
            $_SESSION['user_fullname'] = $row['user_fullname'];

            if ($row['user_role'] === 'admin') {
                header("Location: show_product.php"); exit;
            } else {
                echo "<script>alert('บัญชีนี้เป็นพนักงาน (staff) ไม่มีสิทธิ์เข้าหน้าจัดการสินค้า');</script>";
            }
        } else {
            echo "<script>alert('รหัสผ่านไม่ถูกต้อง');</script>";
        }
    } else {
        echo "<script>alert('ไม่พบบัญชีผู้ใช้นี้');</script>";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>เข้าสู่ระบบ | Payway</title>
  <link rel="stylesheet" href="style.css?v=2">
</head>
<body>
  <div class="page">
    <div class="header">
      <div>
        <div class="title">เข้าสู่ระบบ</div>
        <div class="sub">เฉพาะผู้ดูแลระบบเท่านั้นที่เข้าหน้าจัดการสินค้าได้</div>
      </div>
      <div class="nav">
        <a href="form_user.php">สมัครสมาชิก</a>
      </div>
    </div>

    <div class="container">
      <form method="POST" autocomplete="off">
        <label>ชื่อผู้ใช้</label>
        <input type="text" name="username" required placeholder="username">

        <label>รหัสผ่าน</label>
        <input type="password" name="password" required placeholder="password">

        <button class="btn" type="submit">เข้าสู่ระบบ</button>
      </form>
    </div>

    <div class="footer-note">© Payway • Login</div>
  </div>
</body>
</html>
