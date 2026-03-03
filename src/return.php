<?php
session_start();
// ตรวจสอบการ Login
if (empty($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$userName = $_SESSION['full_name'] ?? 'ผู้ใช้งาน';
$userId = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>คืนอุปกรณ์กีฬา | ระบบยืม-คืนอุปกรณ์กีฬา</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style> body { font-family: 'Kanit', sans-serif; } </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <nav class="bg-slate-900 text-white shadow-md p-4 flex justify-between items-center">
        <div class="font-bold text-cyan-400 text-xl">SportsBorrow <span class="text-sm font-normal text-slate-400 ml-2">ทำรายการคืน</span></div>
        <a href="dashboard.php" class="text-sm hover:text-cyan-300">กลับหน้า Dashboard</a>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="mb-6 flex justify-between items-end">
            <div>
                <h2 class="text-2xl font-semibold mb-2">อุปกรณ์ที่รอการคืน</h2>
                <p class="text-slate-500">รายการอุปกรณ์ที่คุณกำลังยืมอยู่</p>
            </div>
            <a href="borrow.php" class="bg-white text-cyan-600 border border-cyan-600 hover:bg-cyan-50 px-4 py-2 rounded-lg text-sm font-medium transition">
                + ยืมอุปกรณ์เพิ่ม
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-100 text-slate-600 text-sm uppercase">
                    <tr>
                        <th class="p-4 border-b">รหัสการยืม</th>
                        <th class="p-4 border-b">ชื่ออุปกรณ์</th>
                        <th class="p-4 border-b">วันที่ยืม</th>
                        <th class="p-4 border-b">กำหนดคืน</th>
                        <th class="p-4 border-b text-center">จัดการ</th>
                    </tr>
                </thead>
                <tbody id="borrowedTableBody" class="text-sm">
                    </tbody>
            </table>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // โหลดรายการที่กำลังยืมเมื่อเปิดหน้าเว็บ
            loadBorrowedEquipments();
        });

        function loadBorrowedEquipments() {
            $.ajax({
                url: 'api/return_action.php',
                type: 'GET',
                data: { action: 'get_borrowed' },
                dataType: 'json',
                success: function(data) {
                    let html = '';
                    if(data.length === 0) {
                        html = '<tr><td colspan="5" class="p-8 text-center text-slate-500"><div class="text-4xl mb-2">✨</div> คุณไม่มีอุปกรณ์ที่ค้างส่ง</td></tr>';
                    } else {
                        data.forEach(item => {
                            // ตรวจสอบว่าเลยกำหนดคืนหรือยัง (Overdue)
                            let isOverdue = new Date(item.expected_return_date) < new Date();
                            let dateColor = isOverdue ? 'text-red-500 font-bold' : 'text-slate-600';
                            let warningIcon = isOverdue ? '⚠️ ' : '';

                            html += `<tr class="border-b hover:bg-slate-50 transition">
                                <td class="p-4 text-slate-500 font-mono">REC-${item.record_id}</td>
                                <td class="p-4 font-medium text-slate-800">${item.name}</td>
                                <td class="p-4 text-slate-500">${item.borrow_date}</td>
                                <td class="p-4 ${dateColor}">${warningIcon}${item.expected_return_date}</td>
                                <td class="p-4 text-center">
                                    <button onclick="confirmReturn(${item.record_id}, ${item.equipment_id}, '${item.name}')" class="bg-green-100 text-green-700 hover:bg-green-600 hover:text-white px-4 py-1.5 rounded-lg font-medium transition duration-200 shadow-sm">
                                        ส่งคืน
                                    </button>
                                </td>
                            </tr>`;
                        });
                    }
                    $('#borrowedTableBody').html(html);
                }
            });
        }

        function confirmReturn(recordId, equipmentId, equipmentName) {
            $.confirm({
                title: 'ยืนยันการคืนอุปกรณ์',
                content: `คุณต้องการส่งคืน <b>${equipmentName}</b> ใช่หรือไม่?`,
                type: 'green',
                theme: 'modern',
                buttons: {
                    confirm: {
                        text: 'ยืนยันการคืน',
                        btnClass: 'btn-green',
                        action: function () {
                            // ยิง AJAX เพื่อทำการคืน
                            $.ajax({
                                url: 'api/return_action.php',
                                type: 'POST',
                                data: {
                                    action: 'return',
                                    record_id: recordId,
                                    equipment_id: equipmentId
                                },
                                dataType: 'json',
                                success: function(res) {
                                    if(res.status === 'success') {
                                        loadBorrowedEquipments(); // โหลดตารางใหม่
                                        $.alert({title: '🎉 คืนสำเร็จ!', content: res.message, type: 'green', theme: 'modern'});
                                    } else {
                                        $.alert({title: '🚨 ผิดพลาด', content: res.message, type: 'red', theme: 'modern'});
                                    }
                                }
                            });
                        }
                    },
                    cancel: { text: 'ยกเลิก' }
                }
            });
        }
    </script>
</body>
</html>