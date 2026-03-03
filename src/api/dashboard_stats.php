<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

if (empty($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

try {
    // ใช้ SQL SUM เพื่อรวมจำนวนอุปกรณ์ทั้งหมด
    // IFNULL ช่วยจัดการกรณีที่ยังไม่มีอุปกรณ์เลยให้คืนค่าเป็น 0
    $sql = "SELECT 
                IFNULL(SUM(total_quantity), 0) as total_items,
                IFNULL(SUM(available_quantity), 0) as available_items,
                IFNULL(SUM(total_quantity - available_quantity), 0) as borrowed_items
            FROM equipments";
            
    $stmt = $conn->query($sql);
    $stats = $stmt->fetch();

    echo json_encode([
        'status' => 'success',
        'data' => [
            'total' => $stats['total_items'],
            'borrowed' => $stats['borrowed_items'],
            'available' => $stats['available_items']
        ]
    ]);

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database Error: ' . $e->getMessage()]);
}
?>