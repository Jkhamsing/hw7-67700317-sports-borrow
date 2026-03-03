<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

// เช็คสิทธิ์คร่าวๆ ว่าล็อกอินแล้ว
if (empty($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

// รับค่า action (รองรับทั้ง GET และ POST)
$action = $_REQUEST['action'] ?? '';

try {
    switch ($action) {
        
        case 'read':
            $stmt = $conn->query("SELECT * FROM equipments ORDER BY id DESC");
            $data = $stmt->fetchAll();
            echo json_encode($data);
            break;

        case 'create':
            $name = trim($_POST['name'] ?? '');
            $desc = trim($_POST['description'] ?? '');
            $total = (int)($_POST['total_quantity'] ?? 0);
            
            if (empty($name) || $total <= 0) {
                echo json_encode(['status' => 'error', 'message' => 'ข้อมูลไม่ครบถ้วนหรือไม่ถูกต้อง']);
                exit;
            }

            // ตอนสร้างใหม่ available_quantity จะเท่ากับ total_quantity
            $stmt = $conn->prepare("INSERT INTO equipments (name, description, total_quantity, available_quantity) VALUES (:name, :desc, :total, :available)");
            $stmt->execute([
                ':name' => $name,
                ':desc' => $desc,
                ':total' => $total,
                ':available' => $total
            ]);
            
            echo json_encode(['status' => 'success', 'message' => 'เพิ่มอุปกรณ์สำเร็จ']);
            break;

        case 'update':
            $id = (int)($_POST['id'] ?? 0);
            $name = trim($_POST['name'] ?? '');
            $desc = trim($_POST['description'] ?? '');
            $new_total = (int)($_POST['total_quantity'] ?? 0);

            // ดึงข้อมูลเดิมมาคำนวณ available_quantity ใหม่
            $stmt = $conn->prepare("SELECT total_quantity, available_quantity FROM equipments WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $old_data = $stmt->fetch();

            if($old_data) {
                // คำนวณของที่ถูกยืมไปแล้ว
                $borrowed_amount = $old_data['total_quantity'] - $old_data['available_quantity'];
                // available ใหม่ = total ใหม่ - ของที่ถูกยืมอยู่
                $new_available = $new_total - $borrowed_amount;

                if($new_available < 0) {
                    echo json_encode(['status' => 'error', 'message' => 'จำนวนทั้งหมดน้อยกว่าจำนวนที่ถูกยืมไปแล้ว']);
                    exit;
                }

                $updateStmt = $conn->prepare("UPDATE equipments SET name = :name, description = :desc, total_quantity = :total, available_quantity = :available WHERE id = :id");
                $updateStmt->execute([
                    ':name' => $name,
                    ':desc' => $desc,
                    ':total' => $new_total,
                    ':available' => $new_available,
                    ':id' => $id
                ]);
                echo json_encode(['status' => 'success', 'message' => 'อัปเดตข้อมูลสำเร็จ']);
            }
            break;

        case 'delete':
            $id = (int)($_POST['id'] ?? 0);
            $stmt = $conn->prepare("DELETE FROM equipments WHERE id = :id");
            $stmt->execute([':id' => $id]);
            echo json_encode(['status' => 'success', 'message' => 'ลบข้อมูลสำเร็จ']);
            break;

        default:
            echo json_encode(['status' => 'error', 'message' => 'Invalid Action']);
            break;
    }

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database Error: ' . $e->getMessage()]);
}
?>