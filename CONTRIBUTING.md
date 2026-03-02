# 🤝 Contribution Guidelines

เพื่อรักษามาตรฐานของโค้ดให้สะอาดและทำงานร่วมกันได้ง่าย โปรดปฏิบัติตามกฎกติกาดังนี้:

## 📝 Naming Conventions (การตั้งชื่อ)
1. **ตัวแปรและฟังก์ชันใน PHP/JS:** ใช้ `camelCase` 
   - *ตัวอย่าง:* `$userData`, `fetchEquipmentList()`
2. **ชื่อฟิลด์ใน Database:** ใช้ `snake_case`
   - *ตัวอย่าง:* `student_or_staff_id`, `created_at`
3. **ชื่อคลาส (Classes) ใน PHP:** ใช้ `PascalCase`
   - *ตัวอย่าง:* `DatabaseConnection`, `AuthController`
4. **ชื่อไฟล์:** ใช้ตัวพิมพ์เล็กทั้งหมด หากมีหลายคำให้คั่นด้วย `_` (snake_case) หรือ `-` (kebab-case) แบบใดแบบหนึ่งให้สม่ำเสมอ
   - *ตัวอย่าง:* `auth_login.php`, `app.js`

## 💬 Git Commit Messages
ใช้รูปแบบ **Conventional Commits** เพื่อให้ประวัติการ Commit อ่านง่าย:
- `feat:` สำหรับการเพิ่มฟีเจอร์ใหม่ (เช่น `feat: add AJAX login system`)
- `fix:` สำหรับการแก้บั๊ก (เช่น `fix: resolve PDO connection error`)
- `docs:` สำหรับอัปเดตเอกสาร (เช่น `docs: update setup instruction in readme`)
- `style:` สำหรับการปรับแต่ง UI/CSS (เช่น `style: format login button with Tailwind`)
- `refactor:` สำหรับการปรับปรุงโค้ดโดยไม่เปลี่ยนการทำงาน (เช่น `refactor: optimize DB queries`)

*กฎเหล็ก: Commit บ่อยๆ และเขียนข้อความให้ชัดเจนว่า Commit นี้ทำอะไรไปบ้าง*