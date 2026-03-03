# 🏗 Architecture & Database Design

## 📂 โครงสร้างไฟล์ (Directory Structure)
โปรเจกต์นี้ใช้โครงสร้างแบบเรียบง่าย แต่แยกสัดส่วนชัดเจน (Separation of Concerns):

/ (Root Directory)
├── docker-compose.yml       # ตั้งค่า Docker สำหรับรัน Web Server (PHP) และ Database (MySQL)
├── readme.md                # เอกสารอธิบายภาพรวมโปรเจกต์และวิธีรัน (Phase 1)
├── architecture.md          # เอกสารออกแบบฐานข้อมูล Database Schema (Phase 1)
├── task.md                  # Checklist ติดตามความคืบหน้าการทำงาน (Phase 1-4)
├── CONTRIBUTING.md          # เอกสารกำหนดกฎการตั้งชื่อตัวแปรและการ Commit Git
└── src/                     # 🌟 โฟลเดอร์หลักของ Source Code (Web Root)
    │
    ├── config/
    │   └── database.php     # ไฟล์หัวใจหลัก เชื่อมต่อฐานข้อมูลด้วย PDO ป้องกัน SQL Injection
    │
    ├── api/                 # ⚙️ โฟลเดอร์ Backend สำหรับรับ Request จาก AJAX (API)
    │   ├── auth_login.php      # ตรวจสอบรหัสผ่าน (Hash) และสร้าง Session
    │   ├── auth_logout.php     # ทำลาย Session และเตะกลับหน้า Login
    │   ├── dashboard_stats.php # ดึงตัวเลขสถิติแบบ Real-time ไปแสดงที่หน้า Dashboard
    │   ├── equipment_crud.php  # จัดการ CRUD อุปกรณ์กีฬา (เพิ่ม/ดึงข้อมูล/แก้ไข/ลบ)
    │   ├── borrow_action.php   # จัดการ Transaction หักสต็อกและบันทึกการยืม
    │   └── return_action.php   # จัดการ Transaction คืนสต็อกและอัปเดตสถานะเป็น 'returned'
    │
    ├── index.php            # 🚪 หน้าแรก (UI เข้าสู่ระบบ)
    ├── setup.php            # 🛠️ สคริปต์จำลองข้อมูล (สร้างตารางและสร้าง User Admin อัตโนมัติ)
    ├── dashboard.php        # 📊 หน้าหลัก สรุปภาพรวมและแสดงเมนูนำทาง (ตรวจสอบ Session)
    ├── equipments.php       # 🏀 หน้า UI จัดการอุปกรณ์กีฬา (ตาราง + Modal ฟอร์ม)
    ├── borrow.php           # 📝 หน้า UI ทำรายการยืมอุปกรณ์ (คำนวณของว่างและเลือกจำนวนยืม)
    └── return.php           # ↩️ หน้า UI ทำรายการคืนอุปกรณ์ (แสดงรายการที่ค้างและจัดการส่งคืน)
    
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