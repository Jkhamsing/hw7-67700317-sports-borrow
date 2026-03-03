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
    <title>ยืมอุปกรณ์กีฬา | ระบบยืม-คืนอุปกรณ์กีฬา</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style> body { font-family: 'Kanit', sans-serif; } </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <nav class="bg-slate-900 text-white shadow-md p-4 flex justify-between items-center">
        <div class="font-bold text-cyan-400 text-xl">SportsBorrow <span class="text-sm font-normal text-slate-400 ml-2">ทำรายการยืม</span></div>
        <a href="dashboard.php" class="text-sm hover:text-cyan-300">กลับหน้า Dashboard</a>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="mb-6">
            <h2 class="text-2xl font-semibold mb-2">อุปกรณ์ที่พร้อมให้ยืม</h2>
            <p class="text-slate-500">เลือกอุปกรณ์และกำหนดวันคืนที่คุณต้องการ</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-100 text-slate-600 text-sm uppercase">
                    <tr>
                        <th class="p-4 border-b w-16">ID</th>
                        <th class="p-4 border-b">ชื่ออุปกรณ์</th>
                        <th class="p-4 border-b text-center w-32">คงเหลือ</th>
                        <th class="p-4 border-b text-center w-40">จัดการ</th>
                    </tr>
                </thead>
                <tbody id="availableTableBody" class="text-sm">
                </tbody>
            </table>
        </div>
    </div>

    <div id="borrowModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm hidden flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6 relative">
            <h3 class="text-xl font-bold mb-4 border-b pb-2">ยืนยันการยืมอุปกรณ์</h3>
            
            <div class="mb-4 bg-slate-50 p-3 rounded-lg border border-slate-200">
                <p class="text-sm text-slate-500">อุปกรณ์ที่ต้องการยืม:</p>
                <p id="display_eq_name" class="font-semibold text-lg text-slate-800"></p>
            </div>

            <form id="borrowForm" class="space-y-4">
                <input type="hidden" id="eq_id" name="equipment_id">
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">จำนวนที่ยืม *</label>
                        <input type="number" id="borrow_qty" name="quantity" min="1" value="1" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-cyan-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">กำหนดวันคืน *</label>
                        <input type="date" id="return_date" name="expected_return_date" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-cyan-500 outline-none">
                    </div>
                </div>
                <p class="text-xs text-red-500 mt-1">* กรุณาเลือกวันที่คืน และระบุจำนวนไม่เกินที่มีในสต็อก</p>
                
                <div class="flex justify-end space-x-3 pt-4 border-t mt-4">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200">ยกเลิก</button>
                    <button type="submit" class="px-4 py-2 bg-cyan-600 text-white rounded-lg hover:bg-cyan-500 shadow-md">ยืนยันการยืม</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // 1. โหลดรายการอุปกรณ์เมื่อเปิดหน้าเว็บ
            loadAvailableEquipments();

            // 2. ตั้งค่า วันที่คืนเริ่มต้น (พรุ่งนี้) ใน Datepicker
            let tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 1);
            $('#return_date').val(tomorrow.toISOString().split('T')[0]);
            $('#return_date').attr('min', new Date().toISOString().split('T')[0]); 

            // 3. จัดการ Submit ฟอร์มยืม
            $('#borrowForm').on('submit', function(e) {
                e.preventDefault();
                let eq_id = $('#eq_id').val();
                let return_date = $('#return_date').val();
                let qty = $('#borrow_qty').val(); // 🌟 ดึงค่า quantity มาใช้

                $.ajax({
                    url: 'api/borrow_action.php',
                    type: 'POST',
                    data: {
                        action: 'borrow',
                        equipment_id: eq_id,
                        expected_return_date: return_date,
                        quantity: qty // 🌟 ส่ง quantity ไปให้ Backend
                    },
                    dataType: 'json',
                    success: function(res) {
                        if(res.status === 'success') {
                            closeModal();
                            loadAvailableEquipments(); // โหลดตารางใหม่
                            $.alert({title: '🎉 สำเร็จ!', content: res.message, type: 'green', theme: 'modern'});
                        } else {
                            $.alert({title: '🚨 ผิดพลาด', content: res.message, type: 'red', theme: 'modern'});
                        }
                    },
                    error: function() {
                        $.alert({title: '🚨 ข้อผิดพลาด', content: 'ไม่สามารถเชื่อมต่อเซิร์ฟเวอร์ได้', type: 'red', theme: 'modern'});
                    }
                });
            });
        });

        // ฟังก์ชันดึงอุปกรณ์
        function loadAvailableEquipments() {
            $.ajax({
                url: 'api/borrow_action.php',
                type: 'GET',
                data: { action: 'get_available' },
                dataType: 'json',
                success: function(data) {
                    let html = '';
                    if(data.length === 0) {
                        html = '<tr><td colspan="4" class="p-8 text-center text-slate-500"><div class="text-4xl mb-2">🎈</div> ไม่มีอุปกรณ์ว่างให้ยืมในขณะนี้</td></tr>';
                    } else {
                        data.forEach(item => {
                            // 🌟 แก้ไขปุ่ม ยืม ให้ส่งค่า item.available_quantity ไปด้วย
                            html += `<tr class="border-b hover:bg-slate-50 transition">
                                <td class="p-4 text-slate-500">#${item.id}</td>
                                <td class="p-4 font-medium text-slate-800">${item.name}</td>
                                <td class="p-4 text-center text-green-600 font-bold text-lg">${item.available_quantity}</td>
                                <td class="p-4 text-center">
                                    <button onclick="openModal(${item.id}, '${item.name}', ${item.available_quantity})" class="bg-cyan-100 text-cyan-700 hover:bg-cyan-600 hover:text-white px-4 py-1.5 rounded-lg font-medium transition duration-200">
                                        ยืม
                                    </button>
                                </td>
                            </tr>`;
                        });
                    }
                    $('#availableTableBody').html(html);
                }
            });
        }

        // 🌟 แก้ไขฟังก์ชัน openModal ให้รับค่า available_qty
        function openModal(id, name, available_qty) {
            $('#borrowModal').removeClass('hidden');
            $('#eq_id').val(id);
            $('#display_eq_name').text(name);
            // บังคับไม่ให้กรอกเลขเกินจำนวนของที่ว่างอยู่
            $('#borrow_qty').attr('max', available_qty).val(1); 
        }

        function closeModal() {
            $('#borrowModal').addClass('hidden');
        }
    </script>
</body>
</html>