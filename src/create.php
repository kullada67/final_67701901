<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $member_id = $_POST['member_id'];
    $fullname = $_POST['fullname'];
    $faculty = $_POST['faculty'];

    $stmt = $pdo->prepare("INSERT INTO members (member_id, fullname, faculty) VALUES (?, ?, ?)");
    $stmt->execute([$member_id, $fullname, $faculty]);
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เพิ่มข้อมูลสมาชิกใหม่</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">เพิ่มข้อมูลสมาชิกใหม่</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">รหัสนักศึกษา/บุคลากร</label>
                            <input type="text" name="member_id" class="form-control" placeholder="เช่น 41970334" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">ชื่อ-นามสกุล</label>
                            <input type="text" name="fullname" class="form-control" placeholder="เช่น อ.ศรทัศน์ อินทรบุตร" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">คณะต้นสังกัด</label>
                            <input type="text" name="faculty" class="form-control" placeholder="เช่น คณะเทคโนโลยีสารสนเทศ" required>
                        </div>
                        <button type="submit" class="btn btn-success">บันทึกข้อมูล</button>
                        <a href="index.php" class="btn btn-secondary">ย้อนกลับ</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>