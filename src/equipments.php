<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
$userRole = $_SESSION['role'] ?? 'student';
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการอุปกรณ์กีฬา | ระบบยืม-คืนอุปกรณ์กีฬา</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style> body { font-family: 'Kanit', sans-serif; } </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <nav class="bg-slate-900 text-white shadow-md p-4 flex justify-between items-center">
        <div class="font-bold text-cyan-400 text-xl">SportsBorrow <span class="text-sm font-normal text-slate-400 ml-2">จัดการอุปกรณ์</span></div>
        <a href="dashboard.php" class="text-sm hover:text-cyan-300">กลับหน้า Dashboard</a>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-semibold">รายการอุปกรณ์กีฬาทั้งหมด</h2>
            <?php if($userRole === 'admin' || $userRole === 'staff'): ?>
            <button onclick="openModal('add')" class="bg-cyan-600 hover:bg-cyan-500 text-white px-4 py-2 rounded-lg font-medium transition shadow-sm">
                + เพิ่มอุปกรณ์ใหม่
            </button>
            <?php endif; ?>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-100 text-slate-600 text-sm uppercase">
                    <tr>
                        <th class="p-4 border-b">ID</th>
                        <th class="p-4 border-b">ชื่ออุปกรณ์</th>
                        <th class="p-4 border-b">รายละเอียด</th>
                        <th class="p-4 border-b text-center">ทั้งหมด</th>
                        <th class="p-4 border-b text-center">พร้อมยืม</th>
                        <th class="p-4 border-b text-center">จัดการ</th>
                    </tr>
                </thead>
                <tbody id="equipmentTableBody" class="text-sm">
                    </tbody>
            </table>
        </div>
    </div>

    <div id="equipmentModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm hidden flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg p-6 relative">
            <h3 id="modalTitle" class="text-xl font-bold mb-4">เพิ่มอุปกรณ์ใหม่</h3>
            <form id="equipmentForm" class="space-y-4">
                <input type="hidden" id="eq_id" name="id">
                <input type="hidden" id="action" name="action" value="create">
                
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">ชื่ออุปกรณ์ *</label>
                    <input type="text" id="eq_name" name="name" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-cyan-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">รายละเอียด</label>
                    <textarea id="eq_desc" name="description" rows="2" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-cyan-500 outline-none"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">จำนวนทั้งหมด *</label>
                        <input type="number" id="eq_total" name="total_quantity" min="1" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-cyan-500 outline-none">
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 pt-4 border-t">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200">ยกเลิก</button>
                    <button type="submit" class="px-4 py-2 bg-cyan-600 text-white rounded-lg hover:bg-cyan-500">บันทึกข้อมูล</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // โหลดข้อมูลเมื่อเปิดหน้าเว็บ
        $(document).ready(function() {
            loadEquipments();

            // จัดการเมื่อกดปุ่ม Submit ฟอร์ม (เพิ่ม/แก้ไข)
            $('#equipmentForm').on('submit', function(e) {
                e.preventDefault();
                $.ajax({
                    url: 'api/equipment_crud.php',
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(res) {
                        if(res.status === 'success') {
                            closeModal();
                            loadEquipments(); // รีเฟรชตาราง
                            $.alert({title: 'สำเร็จ!', content: res.message, type: 'green', theme: 'modern'});
                        } else {
                            $.alert({title: 'ผิดพลาด', content: res.message, type: 'red', theme: 'modern'});
                        }
                    }
                });
            });
        });

        // ฟังก์ชันดึงข้อมูลมาแสดงในตาราง
        function loadEquipments() {
            $.ajax({
                url: 'api/equipment_crud.php',
                type: 'GET',
                data: { action: 'read' },
                dataType: 'json',
                success: function(data) {
                    let html = '';
                    if(data.length === 0) {
                        html = '<tr><td colspan="6" class="p-4 text-center text-slate-500">ไม่มีข้อมูลอุปกรณ์</td></tr>';
                    } else {
                        data.forEach(item => {
                            html += `<tr class="border-b hover:bg-slate-50 transition">
                                <td class="p-4 text-slate-500">#${item.id}</td>
                                <td class="p-4 font-medium">${item.name}</td>
                                <td class="p-4 text-slate-500">${item.description || '-'}</td>
                                <td class="p-4 text-center font-bold">${item.total_quantity}</td>
                                <td class="p-4 text-center text-green-600 font-bold">${item.available_quantity}</td>
                                <td class="p-4 text-center space-x-2">
                                    <button onclick="openModal('edit', ${item.id}, '${item.name}', '${item.description}', ${item.total_quantity})" class="text-amber-500 hover:text-amber-600 font-medium">แก้ไข</button>
                                    <button onclick="deleteEquipment(${item.id})" class="text-red-500 hover:text-red-600 font-medium">ลบ</button>
                                </td>
                            </tr>`;
                        });
                    }
                    $('#equipmentTableBody').html(html);
                }
            });
        }

        // ฟังก์ชันลบข้อมูล (ใช้ jQuery Confirm ถามก่อนลบ)
        function deleteEquipment(id) {
            $.confirm({
                title: 'ยืนยันการลบ?',
                content: 'คุณแน่ใจหรือไม่ว่าต้องการลบอุปกรณ์นี้? ข้อมูลที่ถูกลบจะไม่สามารถกู้คืนได้',
                type: 'red',
                theme: 'modern',
                buttons: {
                    confirm: {
                        text: 'ลบทิ้ง',
                        btnClass: 'btn-red',
                        action: function () {
                            $.ajax({
                                url: 'api/equipment_crud.php',
                                type: 'POST',
                                data: { action: 'delete', id: id },
                                dataType: 'json',
                                success: function(res) {
                                    if(res.status === 'success') {
                                        loadEquipments();
                                        $.alert({title: 'ลบสำเร็จ', content: 'ลบข้อมูลเรียบร้อยแล้ว', type: 'green', theme: 'modern'});
                                    }
                                }
                            });
                        }
                    },
                    cancel: { text: 'ยกเลิก' }
                }
            });
        }

        // ควบคุม Modal
        function openModal(type, id = '', name = '', desc = '', total = '') {
            $('#equipmentModal').removeClass('hidden');
            if(type === 'add') {
                $('#modalTitle').text('เพิ่มอุปกรณ์ใหม่');
                $('#action').val('create');
                $('#equipmentForm')[0].reset();
            } else {
                $('#modalTitle').text('แก้ไขข้อมูลอุปกรณ์');
                $('#action').val('update');
                $('#eq_id').val(id);
                $('#eq_name').val(name);
                $('#eq_desc').val(desc !== 'null' ? desc : '');
                $('#eq_total').val(total);
            }
        }
        function closeModal() { $('#equipmentModal').addClass('hidden'); }
    </script>
</body>
</html>