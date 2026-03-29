<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // จัดการการเพิ่มข้อมูล
    if ($action === 'create') {
        $member_id = $_POST['member_id'];
        $fullname = $_POST['fullname'];
        $faculty = $_POST['faculty'];

        $stmt = $pdo->prepare("INSERT INTO members (member_id, fullname, faculty) VALUES (?, ?, ?)");
        $stmt->execute([$member_id, $fullname, $faculty]);
        
        // กลับไปหน้าแรก
        header('Location: ../index.php');
        exit;
    }

    // จัดการการแก้ไขข้อมูล
    if ($action === 'update') {
        $id = $_POST['id'];
        $member_id = $_POST['member_id'];
        $fullname = $_POST['fullname'];
        $faculty = $_POST['faculty'];

        $stmt = $pdo->prepare("UPDATE members SET member_id = ?, fullname = ?, faculty = ? WHERE id = ?");
        $stmt->execute([$member_id, $fullname, $faculty, $id]);
        
        // กลับไปหน้าแรก
        header('Location: ../index.php');
        exit;
    }
}
?>