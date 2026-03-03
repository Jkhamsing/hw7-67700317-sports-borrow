<?php
require_once 'config/database.php'; // เรียกใช้การเชื่อมต่อ DB

try {
    // 1. สร้างตาราง users (ถ้ายังไม่มี)
    $sql_create_table = "
    CREATE TABLE IF NOT EXISTS `users` (
      `id` INT AUTO_INCREMENT PRIMARY KEY,
      `student_or_staff_id` VARCHAR(20) NOT NULL UNIQUE,
      `full_name` VARCHAR(100) NOT NULL,
      `password_hash` VARCHAR(255) NOT NULL,
      `role` ENUM('student', 'staff', 'admin') DEFAULT 'student',
      `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";
    $conn->exec($sql_create_table);

    // 2. เคลียร์ข้อมูล admin เก่า (เผื่อมีค้าง)
    $conn->exec("DELETE FROM users WHERE student_or_staff_id = 'admin'");

    // 3. เข้ารหัสผ่าน '1234' ด้วยอัลกอริทึมล่าสุดของ PHP
    $password_plain = '1234';
    $password_hashed = password_hash($password_plain, PASSWORD_DEFAULT);

    // 4. บันทึกข้อมูล Admin ลงฐานข้อมูล
    $stmt = $conn->prepare("INSERT INTO users (student_or_staff_id, full_name, password_hash, role) VALUES (:username, :fullname, :hash, :role)");
    $stmt->execute([
        ':username' => 'admin',
        ':fullname' => 'ผู้ดูแลระบบ (Admin)',
        ':hash' => $password_hashed,
        ':role' => 'admin'
    ]);

    echo "<h2 style='color: green;'>✅ Setup สำเร็จ! สร้างตารางและเพิ่มผู้ใช้ 'admin' รหัสผ่าน '1234' เรียบร้อยแล้ว</h2>";
    echo "<a href='index.php'>คลิกที่นี่เพื่อกลับไปหน้า Login</a>";

} catch (PDOException $e) {
    echo "<h2 style='color: red;'>🚨 เกิดข้อผิดพลาด: " . $e->getMessage() . "</h2>";
}
?>