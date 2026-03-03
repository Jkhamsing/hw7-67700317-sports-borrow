<?php
session_start();

// 🚨 Security Check: ตรวจสอบว่ามี Session user_id หรือไม่
// ถ้าไม่มี (ยังไม่ได้ Login) ให้ Redirect กลับไปหน้า Login ทันที
if (empty($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

// ดึงข้อมูลจาก Session มาใช้งาน
$userName = $_SESSION['full_name'] ?? 'ผู้ใช้งาน';
$userRole = $_SESSION['role'] ?? 'student';
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | ระบบยืม-คืนอุปกรณ์กีฬา</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style> body { font-family: 'Kanit', sans-serif; } </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <nav class="bg-slate-900 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <span class="text-xl font-bold text-cyan-400">SportsBorrow</span>
                    <span class="ml-3 pl-3 border-l border-slate-700 text-sm text-slate-400 hidden sm:block">
                        ศูนย์กีฬา มหาวิทยาลัยศรีปทุม วิทยาเขตชลบุรี
                    </span>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-slate-300">
                        สวัสดี, <span class="font-medium text-white"><?php echo htmlspecialchars($userName); ?></span>
                    </span>
                    <a href="api/auth_logout.php" class="bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white border border-red-500/20 px-4 py-1.5 rounded-lg text-sm transition-all duration-200">
                        ออกจากระบบ
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col md:flex-row gap-6">
        
        <aside class="w-full md:w-64 shrink-0">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4">
                <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3 px-3">เมนูหลัก</div>
                <ul class="space-y-1">
                    <li>
                        <a href="dashboard.php" class="flex items-center px-4 py-2.5 rounded-xl bg-cyan-50 text-cyan-700 font-medium">
                            📊 ภาพรวมระบบ
                        </a>
                    </li>
                    <li>
                        <a href="equipments.php" class="flex items-center px-4 py-2.5 rounded-xl text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition">
                            🏀 จัดการอุปกรณ์กีฬา
                        </a>
                    </li>
                    <li>
    <a href="borrow.php" class="flex items-center px-4 py-2.5 rounded-xl text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition">
        📝 ยืมอุปกรณ์
    </a>
</li>
<li>
    <a href="return.php" class="flex items-center px-4 py-2.5 rounded-xl text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition">
        ↩️ คืนอุปกรณ์
    </a>
</li>
                </ul>
            </div>
        </aside>

        <main class="flex-1">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-6 border-l-4 border-l-cyan-500 relative overflow-hidden">
                <div class="relative z-10">
                    <h2 class="text-2xl font-semibold mb-1 text-slate-800">ยินดีต้อนรับเข้าสู่ระบบจัดการอุปกรณ์</h2>
                    <p class="text-slate-500">สิทธิ์การใช้งานของคุณคือ: <span class="inline-block bg-slate-100 text-slate-700 px-2 py-0.5 rounded text-sm font-medium ml-1"><?php echo strtoupper($userRole); ?></span></p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                    <div class="text-slate-500 text-sm font-medium">อุปกรณ์ทั้งหมดในระบบ</div>
                    <div class="text-3xl font-bold text-slate-800 mt-2"><span id="stat-total">0</span> <span class="text-sm font-normal text-slate-500">รายการ</span></div>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                    <div class="text-slate-500 text-sm font-medium">อุปกรณ์ที่กำลังถูกยืม</div>
                    <div class="text-3xl font-bold text-amber-500 mt-2"><span id="stat-borrowed">0</span> <span class="text-sm font-normal text-slate-500">รายการ</span></div>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                    <div class="text-slate-500 text-sm font-medium">อุปกรณ์พร้อมใช้งาน</div>
                    <div class="text-3xl font-bold text-green-500 mt-2"><span id="stat-available">0</span> <span class="text-sm font-normal text-slate-500">รายการ</span></div>
                </div>
            </div>
        </main>

    </div>

    <script>
        $(document).ready(function() {
            // ดึงข้อมูลสถิติมาแสดงทันทีที่โหลดหน้าเสร็จ
            $.ajax({
                url: 'api/dashboard_stats.php',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if(response.status === 'success') {
                        // นำตัวเลขไปแสดงผลพร้อมทำ Animation เล็กๆ
                        $('#stat-total').text(response.data.total).hide().fadeIn();
                        $('#stat-borrowed').text(response.data.borrowed).hide().fadeIn();
                        $('#stat-available').text(response.data.available).hide().fadeIn();
                    }
                },
                error: function() {
                    
                }
            });
        });
    </script>
</body>
</html>