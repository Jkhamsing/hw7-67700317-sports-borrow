<?php
session_start();
require_once '../config/database.php'; // เรียกใช้งานไฟล์เชื่อมต่อฐานข้อมูล

// กำหนด Header ให้ตอบกลับเป็น JSON
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // ตรวจสอบว่ากรอกข้อมูลครบหรือไม่
    if (empty($username) || empty($password)) {
        echo json_encode(['status' => 'error', 'message' => 'กรุณากรอกรหัสนักศึกษา/Username และรหัสผ่านให้ครบถ้วน']);
        exit;
    }

    try {
        // ใช้ PDO Prepare Statement เพื่อป้องกัน SQL Injection
        $stmt = $conn->prepare("SELECT id, student_or_staff_id, full_name, password_hash, role FROM users WHERE student_or_staff_id = :username LIMIT 1");
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        
        $user = $stmt->fetch();

        // ตรวจสอบว่าพบผู้ใช้ และรหัสผ่าน (ที่ Hash ไว้) ตรงกันหรือไม่
        if ($user && password_verify($password, $user['password_hash'])) {
            
            // สร้าง Session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];
            
            echo json_encode(['status' => 'success', 'message' => 'เข้าสู่ระบบสำเร็จ กำลังพาท่านไปหน้าหลัก...']);
            
        } else {
            echo json_encode(['status' => 'error', 'message' => 'รหัสผู้ใช้หรือรหัสผ่านไม่ถูกต้อง']);
        }

    } catch (PDOException $e) {
        // กรณีเกิด Error ในฝั่ง Database
        echo json_encode(['status' => 'error', 'message' => 'เกิดข้อผิดพลาดของระบบ: ' . $e->getMessage()]);
    }
} else {
    // ป้องกันการเข้าถึงไฟล์นี้โดยตรงผ่าน URL (ต้องส่งแบบ POST เท่านั้น)
    echo json_encode(['status' => 'error', 'message' => 'Invalid Request Method']);
}
?>