<?php
session_start();
require_once '../config/database.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') { header("Location: ../auth/login.php"); exit(); }

$success = '';
$error = '';

// Handle approve/reject actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $deposit_id = intval($_POST['deposit_id']);
    $action = $_POST['action'];
    $admin_note = trim($_POST['admin_note'] ?? '');
    
    // Get deposit info
    $deposit = $conn->query("SELECT * FROM deposits WHERE id = $deposit_id")->fetch_assoc();
    
    if ($deposit && $deposit['status'] == 'pending') {
        if ($action == 'approve') {
            // Update deposit status
            $stmt = $conn->prepare("UPDATE deposits SET status = 'approved', admin_note = ? WHERE id = ?");
            $stmt->bind_param("si", $admin_note, $deposit_id);
            $stmt->execute();
            
            // Add balance to user
            $conn->query("UPDATE users SET balance = balance + {$deposit['amount']} WHERE id = {$deposit['user_id']}");
            
            $success = 'อนุมัติการเติมเงินสำเร็จ!';
        } elseif ($action == 'reject') {
            $stmt = $conn->prepare("UPDATE deposits SET status = 'rejected', admin_note = ? WHERE id = ?");
            $stmt->bind_param("si", $admin_note, $deposit_id);
            $stmt->execute();
            
            $success = 'ปฏิเสธการเติมเงินแล้ว';
        }
    } else {
        $error = 'ไม่พบรายการหรือรายการถูกดำเนินการแล้ว';
    }
}

// Get all deposits with user info
$deposits = $conn->query("
    SELECT d.*, u.username 
    FROM deposits d 
    JOIN users u ON d.user_id = u.id 
    ORDER BY 
        CASE d.status WHEN 'pending' THEN 0 ELSE 1 END,
        d.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการเติมเงิน - Ghost Gaming Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>body { font-family: 'Kanit', sans-serif; }</style>
</head>
<body class="bg-gray-900 min-h-screen text-white">
<!-- Navbar -->
<nav class="bg-gray-800 p-4 flex justify-between items-center">
    <a href="../index.php" class="text-xl font-bold text-indigo-400">
        <i class="fas fa-gamepad mr-2"></i>Ghost Gaming Admin
    </a>
    <div class="flex items-center space-x-4">
        <a href="index.php" class="text-gray-300 hover:text-white">
            <i class="fas fa-tachometer-alt mr-1"></i>Dashboard
        </a>
        <a href="../auth/logout.php" class="text-red-400">
            <i class="fas fa-sign-out-alt mr-1"></i>ออก
        </a>
    </div>
</nav>

<div class="max-w-6xl mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6">
        <i class="fas fa-money-bill-wave text-green-400 mr-3"></i>จัดการคำขอเติมเงิน
    </h1>

    <?php if ($success): ?>
    <div class="bg-green-600/20 border border-green-500 text-green-400 px-6 py-4 rounded-xl mb-6">
        <i class="fas fa-check-circle mr-2"></i><?php echo $success; ?>
    </div>
    <?php endif; ?>

    <?php if ($error): ?>
    <div class="bg-red-600/20 border border-red-500 text-red-400 px-6 py-4 rounded-xl mb-6">
        <i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?>
    </div>
    <?php endif; ?>

    <!-- Stats Cards -->
    <?php
    $pending_count = $conn->query("SELECT COUNT(*) as cnt FROM deposits WHERE status = 'pending'")->fetch_assoc()['cnt'];
    $approved_sum = $conn->query("SELECT COALESCE(SUM(amount), 0) as total FROM deposits WHERE status = 'approved'")->fetch_assoc()['total'];
    ?>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-yellow-600/20 border border-yellow-600 rounded-xl p-6">
            <p class="text-yellow-400 text-sm">รอตรวจสอบ</p>
            <p class="text-3xl font-bold mt-2"><?php echo $pending_count; ?> รายการ</p>
        </div>
        <div class="bg-green-600/20 border border-green-600 rounded-xl p-6">
            <p class="text-green-400 text-sm">ยอดเติมเงินทั้งหมด</p>
            <p class="text-3xl font-bold mt-2">฿<?php echo number_format($approved_sum, 2); ?></p>
        </div>
        <div class="bg-indigo-600/20 border border-indigo-600 rounded-xl p-6">
            <p class="text-indigo-400 text-sm">รายการทั้งหมด</p>
            <p class="text-3xl font-bold mt-2"><?php echo $deposits->num_rows; ?> รายการ</p>
        </div>
    </div>

    <!-- Deposits Table -->
    <div class="bg-gray-800 rounded-xl overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-700">
                <tr>
                    <th class="p-4 text-left">ID</th>
                    <th class="p-4 text-left">ผู้ใช้</th>
                    <th class="p-4 text-right">จำนวนเงิน</th>
                    <th class="p-4 text-center">สลิป</th>
                    <th class="p-4 text-center">สถานะ</th>
                    <th class="p-4 text-left">วันที่</th>
                    <th class="p-4 text-center">จัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($d = $deposits->fetch_assoc()): ?>
                <tr class="border-t border-gray-700 hover:bg-gray-700/50">
                    <td class="p-4">#<?php echo $d['id']; ?></td>
                    <td class="p-4"><?php echo htmlspecialchars($d['username']); ?></td>
                    <td class="p-4 text-right text-green-400 font-semibold">฿<?php echo number_format($d['amount'], 2); ?></td>
                    <td class="p-4 text-center">
                        <?php if ($d['slip_image']): ?>
                        <a href="../<?php echo $d['slip_image']; ?>" target="_blank" 
                           class="text-blue-400 hover:text-blue-300">
                            <i class="fas fa-image mr-1"></i>ดูสลิป
                        </a>
                        <?php else: ?>
                        <span class="text-gray-500">-</span>
                        <?php endif; ?>
                    </td>
                    <td class="p-4 text-center">
                        <span class="px-3 py-1 rounded-full text-xs font-medium
                            <?php 
                            switch($d['status']) {
                                case 'pending': echo 'bg-yellow-600 text-yellow-100'; break;
                                case 'approved': echo 'bg-green-600 text-green-100'; break;
                                case 'rejected': echo 'bg-red-600 text-red-100'; break;
                            }
                            ?>">
                            <?php 
                            switch($d['status']) {
                                case 'pending': echo 'รอตรวจสอบ'; break;
                                case 'approved': echo 'อนุมัติแล้ว'; break;
                                case 'rejected': echo 'ปฏิเสธ'; break;
                            }
                            ?>
                        </span>
                    </td>
                    <td class="p-4 text-sm text-gray-400">
                        <?php echo date('d/m/Y H:i', strtotime($d['created_at'])); ?>
                    </td>
                    <td class="p-4 text-center">
                        <?php if ($d['status'] == 'pending'): ?>
                        <button onclick="openModal(<?php echo $d['id']; ?>, '<?php echo htmlspecialchars($d['username']); ?>', <?php echo $d['amount']; ?>)"
                                class="bg-indigo-600 hover:bg-indigo-700 px-3 py-1 rounded text-sm">
                            <i class="fas fa-edit mr-1"></i>ดำเนินการ
                        </button>
                        <?php else: ?>
                        <span class="text-gray-500 text-sm">-</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Action Modal -->
<div id="actionModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-gray-800 rounded-2xl p-8 max-w-md w-full mx-4 border border-gray-700">
        <h3 class="text-2xl font-bold mb-4">
            <i class="fas fa-edit text-indigo-400 mr-2"></i>ดำเนินการเติมเงิน
        </h3>
        <div id="modalInfo" class="bg-gray-700 rounded-xl p-4 mb-6"></div>
        
        <form method="POST">
            <input type="hidden" id="modal_deposit_id" name="deposit_id">
            
            <div class="mb-4">
                <label class="block text-gray-400 mb-2">หมายเหตุ (ถ้ามี)</label>
                <textarea name="admin_note" rows="2" 
                          class="w-full bg-gray-700 border border-gray-600 rounded-xl px-4 py-3 focus:border-indigo-500 focus:outline-none"
                          placeholder="หมายเหตุสำหรับผู้ใช้"></textarea>
            </div>
            
            <div class="flex gap-3">
                <button type="submit" name="action" value="approve" 
                        class="flex-1 bg-green-600 hover:bg-green-700 py-3 rounded-xl font-semibold transition">
                    <i class="fas fa-check mr-2"></i>อนุมัติ
                </button>
                <button type="submit" name="action" value="reject" 
                        class="flex-1 bg-red-600 hover:bg-red-700 py-3 rounded-xl font-semibold transition">
                    <i class="fas fa-times mr-2"></i>ปฏิเสธ
                </button>
            </div>
        </form>
        
        <button onclick="closeModal()" class="w-full mt-4 bg-gray-700 hover:bg-gray-600 py-3 rounded-xl transition">
            ยกเลิก
        </button>
    </div>
</div>

<script>
function openModal(id, username, amount) {
    document.getElementById('modal_deposit_id').value = id;
    document.getElementById('modalInfo').innerHTML = `
        <p><span class="text-gray-400">ผู้ใช้:</span> ${username}</p>
        <p><span class="text-gray-400">จำนวนเงิน:</span> <span class="text-green-400 font-semibold">฿${amount.toLocaleString('th-TH', {minimumFractionDigits: 2})}</span></p>
    `;
    document.getElementById('actionModal').classList.remove('hidden');
    document.getElementById('actionModal').classList.add('flex');
}

function closeModal() {
    document.getElementById('actionModal').classList.add('hidden');
    document.getElementById('actionModal').classList.remove('flex');
}
</script>
</body>
</html>
