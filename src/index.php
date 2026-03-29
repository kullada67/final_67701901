<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require 'config/db.php';
$stmt = $pdo->query("SELECT * FROM members ORDER BY created_at DESC");
$members = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Member Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>ระบบจัดการข้อมูลสมาชิก</h2>
        <div>
            <span class="me-3">ผู้ใช้งาน: <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></span>
            <a href="create.php" class="btn btn-success">+ เพิ่มสมาชิกใหม่</a>
            <a href="logout.php" class="btn btn-danger">ออกจากระบบ</a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>รหัส</th>
                        <th>ชื่อ-นามสกุล</th>
                        <th>คณะต้นสังกัด</th>
                        <th>วันที่เพิ่ม</th>
                        <th>จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($members as $index => $row): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($row['member_id']) ?></td>
                        <td><?= htmlspecialchars($row['fullname']) ?></td>
                        <td><?= htmlspecialchars($row['faculty']) ?></td>
                        <td><?= $row['created_at'] ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">แก้ไข</a>
                            <button class="btn btn-danger btn-sm" onclick="confirmDelete(<?= $row['id'] ?>)">ลบ</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.js"></script>
<script>
function confirmDelete(id) {
    $.confirm({
        title: 'ยืนยันการลบ?',
        content: 'คุณแน่ใจหรือไม่ว่าต้องการลบข้อมูลสมาชิกท่านนี้?',
        type: 'red',
        buttons: {
            confirm: {
                text: 'ลบเลย',
                btnClass: 'btn-danger',
                action: function () {
                    window.location.href = 'delete.php?id=' + id;
                }
            },
            cancel: {
                text: 'ยกเลิก'
            }
        }
    });
}
</script>
</body>
</html>