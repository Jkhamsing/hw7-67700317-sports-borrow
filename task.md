# ✅ Project Checklist & Phases

## Phase 1: Database & Authentication (Login System)
- [ x] Setup Docker environment (PHP + MySQL).
- [ x] สร้างฐานข้อมูลและรัน SQL script จาก `architecture.md`.
- [ x] สร้างไฟล์ `config/database.php` เชื่อมต่อ DB ด้วย PDO พร้อม Try-Catch.
- [ x] ออกแบบหน้า Login (`index.php`) ด้วย Tailwind CSS.
- [ ] เขียน jQuery AJAX ส่งข้อมูล Login ไปที่ `api/auth_login.php`.
- [ ] เขียน Backend เช็ค Session, ใช้ `password_verify()`, ป้องกัน SQL Injection.
- [ ] ติดตั้งและเรียกใช้ jQuery Confirm แจ้งเตือนเมื่อ Login สำเร็จ/ไม่สำเร็จ.

## Phase 2: Dashboard & Equipment Management (CRUD)
- [ ] ออกแบบหน้าต่าง Dashboard สรุปจำนวนอุปกรณ์.
- [ ] สร้างฟอร์มเพิ่ม/แก้ไข อุปกรณ์กีฬา (Modal หรือหน้าแยก).
- [ ] เขียน API (`api/equipment_crud.php`) สำหรับ Create, Read, Update, Delete.
- [ ] เขียน AJAX ดึงข้อมูลอุปกรณ์มาแสดงผลในรูปแบบตารางอย่างลื่นไหล.
- [ ] ใส่ jQuery Confirm ยืนยันก่อนลบข้อมูลอุปกรณ์.

## Phase 3: Borrow - Return Logic
- [ ] สร้างหน้าสำหรับกด "ยืมอุปกรณ์" (หักลบ `available_quantity`).
- [ ] สร้างหน้าสำหรับกด "คืนอุปกรณ์" (บวกเพิ่ม `available_quantity` และอัปเดตสถานะ).
- [ ] เขียน API จัดการ Transaction การยืม-คืน (ใช้ PDO Transaction เพื่อความชัวร์).

## Phase 4: UI/UX Polish & Final Testing
- [ ] ตรวจสอบความ Responsive ของ UI บนมือถือและแท็บเล็ต.
- [ ] ทำความสะอาดโค้ด (Refactoring) ลบ `console.log` หรือตัวแปรที่ไม่ได้ใช้.
- [ ] ทดสอบระบบเสมือนเป็นผู้ใช้จริง (User Acceptance Testing).