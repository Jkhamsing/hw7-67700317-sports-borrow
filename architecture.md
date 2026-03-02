# 🏗 Architecture & Database Design

## 📂 โครงสร้างไฟล์ (Directory Structure)
โปรเจกต์นี้ใช้โครงสร้างแบบเรียบง่าย แต่แยกสัดส่วนชัดเจน (Separation of Concerns):

```text
/
├── api/                  # โฟลเดอร์สำหรับรับ Request จาก AJAX (Backend logic)
│   ├── auth_login.php
│   ├── equipment_crud.php
│   └── borrow_action.php
├── assets/               # CSS, JS, Images
│   ├── css/
│   └── js/
│       └── app.js        # ไฟล์หลักสำหรับเขียน jQuery/AJAX
├── components/           # ไฟล์ UI ที่ใช้ซ้ำ (Header, Sidebar, Footer)
├── config/
│   └── database.php      # ไฟล์เชื่อมต่อ DB ด้วย PDO
├── docker-compose.yml
├── index.php             # หน้าแรก (Login)
├── dashboard.php         # หน้าหลักหลัง Login
└── ...
-- 1. ตารางผู้ใช้งาน (นักศึกษา/บุคลากร/Admin)
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `student_or_staff_id` VARCHAR(20) NOT NULL UNIQUE,
  `full_name` VARCHAR(100) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('student', 'staff', 'admin') DEFAULT 'student',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. ตารางอุปกรณ์กีฬา
CREATE TABLE `equipments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT,
  `total_quantity` INT NOT NULL DEFAULT 0,
  `available_quantity` INT NOT NULL DEFAULT 0,
  `image_url` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. ตารางบันทึกการยืม-คืน
CREATE TABLE `borrow_records` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `equipment_id` INT NOT NULL,
  `borrow_date` DATETIME NOT NULL,
  `expected_return_date` DATETIME NOT NULL,
  `actual_return_date` DATETIME DEFAULT NULL,
  `status` ENUM('borrowed', 'returned', 'overdue') DEFAULT 'borrowed',
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`equipment_id`) REFERENCES `equipments`(`id`) ON DELETE CASCADE
);