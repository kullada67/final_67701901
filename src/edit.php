<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require 'config/db.php';
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM members WHERE id = ?");
$stmt->execute([$id]);
$member = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $member_id = $_POST['member_id'];
    $fullname = $_POST['fullname'];
    $faculty = $_POST['faculty'];

    $stmt = $pdo->prepare("UPDATE members SET member_id = ?, fullname = ?, faculty = ? WHERE id = ?");
    $stmt->execute([$member_id, $fullname, $faculty, $id]);
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขข้อมูล</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-sm mx-auto" style="max-width: 600px;">
        <div class="card-header bg-warning"><h4>แก้ไขข้อมูลสมาชิก</h4></div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">รหัสนักศึกษา/บุคลากร</label>
                    <input type="text" name="member_id" class="form-control" value="<?= htmlspecialchars($member['member_id']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">ชื่อ-นามสกุล</label>
                    <input type="text" name="fullname" class="form-control" value="<?= htmlspecialchars($member['fullname']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">คณะต้นสังกัด</label>
                    <input type="text" name="faculty" class="form-control" value="<?= htmlspecialchars($member['faculty']) ?>" required>
                </div>
                <button type="submit" class="btn btn-warning">อัปเดตข้อมูล</button>
                <a href="index.php" class="btn btn-secondary">ยกเลิก</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>