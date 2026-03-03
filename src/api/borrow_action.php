<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

// เช็คสิทธิ์ว่า Login แล้ว
if (empty($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];
$action = $_REQUEST['action'] ?? '';

try {
    switch ($action) {
        
        // 1. ดึงข้อมูลอุปกรณ์ที่ยังว่างอยู่
        case 'get_available':
            $stmt = $conn->query("SELECT id, name, available_quantity FROM equipments WHERE available_quantity > 0 ORDER BY name ASC");
            $data = $stmt->fetchAll();
            echo json_encode($data);
            break;

        // 2. ทำรายการยืม (ใช้ Transaction เพื่อความชัวร์)
        case 'borrow':
            $equipment_id = (int)($_POST['equipment_id'] ?? 0);
            $expected_return_date = $_POST['expected_return_date'] ?? '';
            $quantity = (int)($_POST['quantity'] ?? 1); // รับค่าจำนวนที่ยืม

            if ($equipment_id <= 0 || empty($expected_return_date) || $quantity <= 0) {
                echo json_encode(['status' => 'error', 'message' => 'ข้อมูลไม่ครบถ้วน หรือจำนวนไม่ถูกต้อง']);
                exit;
            }

            $conn->beginTransaction();

            try {
                // เช็คจำนวนคงเหลือ
                $stmtCheck = $conn->prepare("SELECT available_quantity FROM equipments WHERE id = :id FOR UPDATE");
                $stmtCheck->execute([':id' => $equipment_id]);
                $eq = $stmtCheck->fetch();

                if (!$eq || $eq['available_quantity'] < $quantity) {
                    throw new Exception("อุปกรณ์มีไม่เพียงพอ (เหลือเพียง {$eq['available_quantity']} ชิ้น)");
                }

                // บันทึกการยืมพร้อมจำนวน
                $borrow_date = date('Y-m-d H:i:s');
                $stmtInsert = $conn->prepare("INSERT INTO borrow_records (user_id, equipment_id, quantity, borrow_date, expected_return_date, status) VALUES (:user_id, :eq_id, :qty, :b_date, :r_date, 'borrowed')");
                $stmtInsert->execute([
                    ':user_id' => $user_id,
                    ':eq_id' => $equipment_id,
                    ':qty' => $quantity, // บันทึกจำนวน
                    ':b_date' => $borrow_date,
                    ':r_date' => $expected_return_date . ' 23:59:59'
                ]);

                // หักลบ available_quantity ตามจำนวนที่ยืมจริง
                $stmtUpdate = $conn->prepare("UPDATE equipments SET available_quantity = available_quantity - :qty WHERE id = :id");
                $stmtUpdate->execute([':qty' => $quantity, ':id' => $equipment_id]);

                $conn->commit();
                echo json_encode(['status' => 'success', 'message' => "บันทึกการยืมจำนวน {$quantity} ชิ้นสำเร็จ!"]);

            } catch (Exception $e) {
                $conn->rollBack();
                echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
            }
            break;

        default:
            echo json_encode(['status' => 'error', 'message' => 'Invalid Action']);
            break;
    }

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database Error: ' . $e->getMessage()]);
}
?>