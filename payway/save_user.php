<?php
require 'con_db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['user_username'] ?? '');
    $p = trim($_POST['user_password'] ?? '');
    $f = trim($_POST['user_fullname'] ?? '');
    $e = trim($_POST['user_email'] ?? '');
    $t = trim($_POST['user_phone'] ?? '');
    $r = trim($_POST['user_role'] ?? '');

    if ($u === '' || $p === '' || $f === '' || $e === '' || $t === '' || $r === '') {
        echo "<script>alert('กรอกข้อมูลให้ครบถ้วน'); history.back();</script>"; exit;
    }

    // ตรวจซ้ำ username / email
    $chk = $conn->prepare("SELECT 1 FROM user WHERE user_username = ? OR user_email = ? LIMIT 1");
    $chk->bind_param("ss", $u, $e);
    $chk->execute(); $chk->store_result();
    if ($chk->num_rows > 0) {
        echo "<script>alert('มีชื่อผู้ใช้หรืออีเมลนี้อยู่แล้ว'); history.back();</script>"; exit;
    }
    $chk->close();

    // hash password
    $hash = password_hash($p, PASSWORD_DEFAULT);

    $ins = $conn->prepare("
        INSERT INTO user (user_username, user_password, user_fullname, user_email, user_phone, user_role)
        VALUES (?,?,?,?,?,?)
    ");
    $ins->bind_param("ssssss", $u, $hash, $f, $e, $t, $r);

    if ($ins->execute()) {
        echo "<script>alert('สมัครสมาชิกสำเร็จ! เข้าสู่ระบบได้เลย'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('เกิดข้อผิดพลาดในการบันทึก'); history.back();</script>";
    }
    $ins->close();
    $conn->close();
} else {
    header("Location: form_user.php"); exit;
}
