# 🏀 Sports Borrowing System (ระบบยืม-คืนอุปกรณ์กีฬา)

ระบบเว็บแอปพลิเคชันสำหรับจัดการการยืมและคืนอุปกรณ์กีฬา ออกแบบมาเพื่อให้บุคลากรและนักศึกษาใช้งานได้ง่าย ไม่ซับซ้อน ทำงานได้อย่างรวดเร็วและปลอดภัย

## 🚀 เทคโนโลยีที่ใช้ (Tech Stack)
- **Frontend:** HTML5, Tailwind CSS (UI), jQuery & AJAX (Dynamic requests), jQuery Confirm (Alerts/Modals)
- **Backend:** PHP 8+ (PDO สำหรับป้องกัน SQL Injection)
- **Database:** MySQL
- **Environment:** Docker & Docker Compose

## 🛠 การติดตั้งและรันโปรเจกต์ด้วย Docker

1. Clone โปรเจกต์ลงมาที่เครื่องของคุณ
2. เปิด Terminal แล้วเข้าไปที่โฟลเดอร์โปรเจกต์
3. รันคำสั่งด้านล่างเพื่อสร้างและรัน Container:
   ```bash
   docker-compose up -d --build
4. ระบบจะทำการรัน Web Server และ Database ขึ้นมา

5. เข้าใช้งานระบบได้ที่: http://localhost:8080 (หรือพอร์ตที่คุณตั้งค่าไว้)

6. หากต้องการหยุดรัน ให้ใช้คำสั่ง:

Bash

docker-compose down