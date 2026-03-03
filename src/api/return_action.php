<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

if (empty($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];
$action = $_REQUEST['action'] ?? '';

try {
    switch ($action) {
        
        // 1. ดึงข้อมูลรายการที่กำลังยืมอยู่ของผู้ใช้นี้
        case 'get_borrowed':
            $sql = "SELECT 
                        br.id as record_id, 
                        br.equipment_id,
                        e.name, 
                        DATE_FORMAT(br.borrow_date, '%d/%m/%Y %H:%i') as borrow_date, 
                        DATE_FORMAT(br.expected_return_date, '%d/%m/%Y') as expected_return_date
                    FROM borrow_records br
                    JOIN equipments e ON br.equipment_id = e.id
                    WHERE br.user_id = :user_id AND br.status = 'borrowed'
                    ORDER BY br.expected_return_date ASC";
            
            $stmt = $conn->prepare($sql);
            $stmt->execute([':user_id' => $user_id]);
            $data = $stmt->fetchAll();
            echo json_encode($data);
            break;

        // 2. ทำรายการคืน (ใช้ Transaction)
        case 'return':
            $record_id = (int)($_POST['record_id'] ?? 0);
            $equipment_id = (int)($_POST['equipment_id'] ?? 0);

            if ($record_id <= 0 || $equipment_id <= 0) {
                echo json_encode(['status' => 'error', 'message' => 'ข้อมูลไม่ครบถ้วน']);
                exit;
            }

            $conn->beginTransaction();

            try {
                // ดึงจำนวนที่ยืมไปจากตาราง record
                $stmtCheck = $conn->prepare("SELECT quantity FROM borrow_records WHERE id = :record_id AND user_id = :user_id AND status = 'borrowed' FOR UPDATE");
                $stmtCheck->execute([':record_id' => $record_id, ':user_id' => $user_id]);
                $record = $stmtCheck->fetch();

                if (!$record) {
                    throw new Exception("ไม่พบรายการยืมนี้ หรือคุณไม่มีสิทธิ์คืนอุปกรณ์นี้");
                }

                $borrowed_qty = $record['quantity']; // จำนวนที่ต้องคืนสต็อก

                // อัปเดตสถานะการคืน
                $actual_return_date = date('Y-m-d H:i:s');
                $stmtUpdateRecord = $conn->prepare("UPDATE borrow_records SET status = 'returned', actual_return_date = :return_date WHERE id = :record_id");
                $stmtUpdateRecord->execute([':return_date' => $actual_return_date, ':record_id' => $record_id]);

                // บวกจำนวน available_quantity กลับเข้าไปตามจำนวนที่ยืมจริง
                $stmtUpdateEq = $conn->prepare("UPDATE equipments SET available_quantity = available_quantity + :qty WHERE id = :eq_id");
                $stmtUpdateEq->execute([':qty' => $borrowed_qty, ':eq_id' => $equipment_id]);

                $conn->commit();
                echo json_encode(['status' => 'success', 'message' => 'คืนอุปกรณ์สำเร็จ! ระบบได้อัปเดตสต็อกแล้ว']);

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