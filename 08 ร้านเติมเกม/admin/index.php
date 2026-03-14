<?php
require_once '../config/database.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') { header("Location: ../auth/login.php"); exit(); }
$games = $conn->query("SELECT * FROM games ORDER BY id DESC");
$users = $conn->query("SELECT * FROM users ORDER BY id DESC");
$txns = $conn->query("SELECT t.*, u.username, g.name as game_name FROM transactions t JOIN users u ON t.user_id=u.id JOIN games g ON t.game_id=g.id ORDER BY t.id DESC LIMIT 20");
$stats = [
    'users' => $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'],
    'games' => $conn->query("SELECT COUNT(*) as c FROM games")->fetch_assoc()['c'],
    'txns' => $conn->query("SELECT COUNT(*) as c FROM transactions")->fetch_assoc()['c'],
    'revenue' => $conn->query("SELECT SUM(amount) as s FROM transactions WHERE status='completed'")->fetch_assoc()['s'] ?? 0
];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Ghost Gaming</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>body{font-family:'Kanit';}.tab-btn.active{background:#6366f1;}</style>
</head>
<body class="bg-gray-900 min-h-screen text-white">
<nav class="bg-gray-800 p-4 flex justify-between">
    <a href="../index.php" class="text-xl font-bold text-indigo-400"><i class="fas fa-gamepad mr-2"></i>Ghost Gaming Admin</a>
    <div class="flex items-center gap-4">
        <a href="packages.php" class="bg-purple-600 hover:bg-purple-700 px-4 py-2 rounded transition">
            <i class="fas fa-box mr-1"></i>จัดการแพ็คเกจ
        </a>
        <a href="deposits.php" class="bg-green-600 hover:bg-green-700 px-4 py-2 rounded transition">
            <i class="fas fa-money-bill-wave mr-1"></i>จัดการเติมเงิน
        </a>
        <a href="../auth/logout.php" class="text-red-400"><i class="fas fa-sign-out-alt mr-1"></i>ออก</a>
    </div>
</nav>
<div class="max-w-6xl mx-auto p-6">
    <!-- Stats -->
    <div class="grid grid-cols-4 gap-4 mb-8">
        <div class="bg-indigo-600 rounded-xl p-4"><div class="text-3xl font-bold"><?php echo $stats['users']; ?></div><div>ผู้ใช้</div></div>
        <div class="bg-green-600 rounded-xl p-4"><div class="text-3xl font-bold"><?php echo $stats['games']; ?></div><div>เกม</div></div>
        <div class="bg-yellow-600 rounded-xl p-4"><div class="text-3xl font-bold"><?php echo $stats['txns']; ?></div><div>รายการเติม</div></div>
        <div class="bg-purple-600 rounded-xl p-4"><div class="text-3xl font-bold">฿<?php echo number_format($stats['revenue']); ?></div><div>รายได้</div></div>
    </div>
    <!-- Tabs -->
    <div class="flex gap-2 mb-6">
        <button class="tab-btn active px-6 py-2 rounded bg-gray-700" onclick="showTab('games')"><i class="fas fa-gamepad mr-1"></i>เกม</button>
        <button class="tab-btn px-6 py-2 rounded bg-gray-700" onclick="showTab('users')"><i class="fas fa-users mr-1"></i>ผู้ใช้</button>
        <button class="tab-btn px-6 py-2 rounded bg-gray-700" onclick="showTab('txns')"><i class="fas fa-history mr-1"></i>รายการ</button>
    </div>
    <!-- Games Tab -->
    <div id="tab-games">
        <div class="flex justify-between mb-4">
            <h2 class="text-xl font-bold">จัดการเกม</h2>
            <button onclick="document.getElementById('addGameModal').classList.remove('hidden')" class="bg-green-600 px-4 py-2 rounded"><i class="fas fa-plus mr-1"></i>เพิ่มเกม</button>
        </div>
        <div class="bg-gray-800 rounded-xl overflow-hidden">
            <table class="w-full"><thead class="bg-gray-700"><tr><th class="p-3">ID</th><th class="p-3">ชื่อ</th><th class="p-3">รูป</th><th class="p-3">สถานะ</th><th class="p-3">จัดการ</th></tr></thead>
            <tbody>
            <?php while($g = $games->fetch_assoc()): ?>
            <tr class="border-t border-gray-700">
                <td class="p-3 text-center"><?php echo $g['id']; ?></td>
                <td class="p-3"><?php echo htmlspecialchars($g['name']); ?></td>
                <td class="p-3"><img src="<?php echo $g['image']; ?>" class="w-10 h-10 rounded object-cover"></td>
                <td class="p-3 text-center"><span class="px-2 py-1 rounded text-xs <?php echo $g['status']=='active'?'bg-green-600':'bg-red-600'; ?>"><?php echo $g['status']; ?></span></td>
                <td class="p-3 text-center">
                    <a href="edit_game.php?id=<?php echo $g['id']; ?>" class="text-blue-400 mr-2"><i class="fas fa-edit"></i></a>
                    <a href="delete_game.php?id=<?php echo $g['id']; ?>" onclick="return confirm('ลบเกมนี้?')" class="text-red-400"><i class="fas fa-trash"></i></a>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody></table>
        </div>
    </div>
    <!-- Users Tab -->
    <div id="tab-users" class="hidden">
        <div class="flex justify-between mb-4">
            <h2 class="text-xl font-bold">จัดการผู้ใช้</h2>
            <button onclick="document.getElementById('addUserModal').classList.remove('hidden')" class="bg-green-600 px-4 py-2 rounded"><i class="fas fa-plus mr-1"></i>เพิ่มผู้ใช้</button>
        </div>
        <div class="bg-gray-800 rounded-xl overflow-hidden">
            <table class="w-full"><thead class="bg-gray-700"><tr><th class="p-3">ID</th><th class="p-3">ชื่อ</th><th class="p-3">อีเมล</th><th class="p-3">ยอดเงิน</th><th class="p-3">Role</th><th class="p-3">จัดการ</th></tr></thead>
            <tbody>
            <?php $users = $conn->query("SELECT * FROM users ORDER BY id DESC"); while($u = $users->fetch_assoc()): ?>
            <tr class="border-t border-gray-700">
                <td class="p-3 text-center"><?php echo $u['id']; ?></td>
                <td class="p-3"><?php echo htmlspecialchars($u['username']); ?></td>
                <td class="p-3"><?php echo htmlspecialchars($u['email']); ?></td>
                <td class="p-3 text-center text-green-400">฿<?php echo number_format($u['balance'],2); ?></td>
                <td class="p-3 text-center"><span class="px-2 py-1 rounded text-xs <?php echo $u['role']=='admin'?'bg-yellow-600':'bg-gray-600'; ?>"><?php echo $u['role']; ?></span></td>
                <td class="p-3 text-center">
                    <a href="edit_user.php?id=<?php echo $u['id']; ?>" class="text-blue-400 mr-2"><i class="fas fa-edit"></i></a>
                    <?php if($u['id'] != $_SESSION['user_id']): ?><a href="delete_user.php?id=<?php echo $u['id']; ?>" onclick="return confirm('ลบผู้ใช้นี้?')" class="text-red-400"><i class="fas fa-trash"></i></a><?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody></table>
        </div>
    </div>
    <!-- Transactions Tab -->
    <div id="tab-txns" class="hidden">
        <h2 class="text-xl font-bold mb-4">รายการเติมล่าสุด</h2>
        <div class="bg-gray-800 rounded-xl overflow-hidden">
            <table class="w-full"><thead class="bg-gray-700"><tr><th class="p-3">ID</th><th class="p-3">ผู้ใช้</th><th class="p-3">เกม</th><th class="p-3">แพ็คเกจ</th><th class="p-3">จำนวน</th><th class="p-3">สถานะ</th></tr></thead>
            <tbody>
            <?php while($t = $txns->fetch_assoc()): ?>
            <tr class="border-t border-gray-700">
                <td class="p-3 text-center"><?php echo $t['id']; ?></td>
                <td class="p-3"><?php echo htmlspecialchars($t['username']); ?></td>
                <td class="p-3"><?php echo htmlspecialchars($t['game_name']); ?></td>
                <td class="p-3"><?php echo htmlspecialchars($t['package_name']); ?></td>
                <td class="p-3 text-center text-green-400">฿<?php echo number_format($t['amount'],2); ?></td>
                <td class="p-3 text-center"><span class="px-2 py-1 rounded text-xs bg-green-600"><?php echo $t['status']; ?></span></td>
            </tr>
            <?php endwhile; ?>
            </tbody></table>
        </div>
    </div>
</div>
<!-- Add Game Modal -->
<div id="addGameModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center">
    <div class="bg-gray-800 rounded-xl p-6 w-96">
        <h3 class="text-xl font-bold mb-4">เพิ่มเกม</h3>
        <form action="add_game.php" method="POST">
            <input type="text" name="name" class="w-full bg-gray-700 rounded px-4 py-2 mb-3" placeholder="ชื่อเกม" required>
            <input type="text" name="image" class="w-full bg-gray-700 rounded px-4 py-2 mb-3" placeholder="URL รูปภาพ">
            <textarea name="description" class="w-full bg-gray-700 rounded px-4 py-2 mb-3" placeholder="รายละเอียด"></textarea>
            <div class="flex gap-2">
                <button type="button" onclick="this.closest('.fixed').classList.add('hidden')" class="flex-1 bg-gray-600 py-2 rounded">ยกเลิก</button>
                <button type="submit" class="flex-1 bg-green-600 py-2 rounded">เพิ่ม</button>
            </div>
        </form>
    </div>
</div>
<!-- Add User Modal -->
<div id="addUserModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center">
    <div class="bg-gray-800 rounded-xl p-6 w-96">
        <h3 class="text-xl font-bold mb-4">เพิ่มผู้ใช้</h3>
        <form action="add_user.php" method="POST">
            <input type="text" name="username" class="w-full bg-gray-700 rounded px-4 py-2 mb-3" placeholder="ชื่อผู้ใช้" required>
            <input type="email" name="email" class="w-full bg-gray-700 rounded px-4 py-2 mb-3" placeholder="อีเมล" required>
            <input type="password" name="password" class="w-full bg-gray-700 rounded px-4 py-2 mb-3" placeholder="รหัสผ่าน" required>
            <input type="number" name="balance" class="w-full bg-gray-700 rounded px-4 py-2 mb-3" placeholder="ยอดเงิน" value="0">
            <select name="role" class="w-full bg-gray-700 rounded px-4 py-2 mb-3"><option value="user">User</option><option value="admin">Admin</option></select>
            <div class="flex gap-2">
                <button type="button" onclick="this.closest('.fixed').classList.add('hidden')" class="flex-1 bg-gray-600 py-2 rounded">ยกเลิก</button>
                <button type="submit" class="flex-1 bg-green-600 py-2 rounded">เพิ่ม</button>
            </div>
        </form>
    </div>
</div>
<script>
function showTab(t){document.querySelectorAll('[id^="tab-"]').forEach(e=>e.classList.add('hidden'));document.getElementById('tab-'+t).classList.remove('hidden');document.querySelectorAll('.tab-btn').forEach(e=>e.classList.remove('active'));event.target.classList.add('active');}
</script>
</body></html>
