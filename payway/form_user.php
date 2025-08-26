<?php /* REGISTER FORM */ ?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>สมัครสมาชิก | Payway</title>
  <link rel="stylesheet" href="style.css?v=2">
</head>
<body>
  <div class="page">
    <div class="header">
      <div>
        <div class="title">สมัครสมาชิก</div>
        <div class="sub">สร้างบัญชีสำหรับเข้าสู่ระบบจัดการ</div>
      </div>
      <div class="nav">
        <a href="login.php">เข้าสู่ระบบ</a>
      </div>
    </div>

    <div class="container">
      <form action="save_user.php" method="POST" autocomplete="off">
        <div class="grid grid-2">
          <div>
            <label>ชื่อผู้ใช้งาน</label>
            <input type="text" name="user_username" required placeholder="เช่น boss123">
          </div>
          <div>
            <label>รหัสผ่าน</label>
            <input type="password" name="user_password" required placeholder="อย่างน้อย 6 ตัวอักษร">
          </div>

          <div>
            <label>ชื่อ-นามสกุล</label>
            <input type="text" name="user_fullname" required placeholder="ชื่อ นามสกุล">
          </div>
          <div>
            <label>อีเมล</label>
            <input type="email" name="user_email" required placeholder="you@mail.com">
          </div>

          <div>
            <label>เบอร์โทรศัพท์</label>
            <input type="text" name="user_phone" required placeholder="08x-xxx-xxxx">
          </div>
          <div>
            <label>สถานะ</label>
            <select name="user_role" required>
              <option value="">— เลือกสถานะ —</option>
              <option value="admin">ผู้ดูแลระบบ</option>
              <option value="staff">พนักงาน</option>
            </select>
          </div>
        </div>

        <button class="btn" type="submit">บันทึกการสมัคร</button>
        <div class="helper">มีบัญชีแล้ว? กดที่ <span class="kbd">เข้าสู่ระบบ</span> ด้านบน</div>
      </form>
    </div>

    <div class="footer-note">© Payway • สมัครสมาชิก</div>
  </div>
</body>
</html>
