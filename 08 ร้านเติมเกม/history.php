<?php
require_once 'config/database.php';
if (!isset($_SESSION['user_id'])) { header("Location: auth/login.php"); exit(); }
$txns = $conn->query("SELECT t.*, g.name as game_name FROM transactions t JOIN games g ON t.game_id = g.id WHERE t.user_id = " . $_SESSION['user_id'] . " ORDER BY t.created_at DESC");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ประวัติการเติม</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>body{font-family:'Kanit';}</style>
</head>
<body class="bg-gray-900 min-h-screen text-white">
<nav class="bg-gray-800 p-4 flex justify-between">
    <a href="index.php" class="text-xl font-bold text-indigo-400"><i class="fas fa-gamepad mr-2"></i>Ghost Gaming</a>
    <div class="flex gap-4">
        <a href="index.php" class="text-gray-300 hover:text-white">หน้าหลัก</a>
        <a href="auth/logout.php" class="text-red-400">ออกจากระบบ</a>
    </div>
</nav>
<div class="max-w-4xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6"><i class="fas fa-history mr-2"></i>ประวัติการเติมเกม</h1>
    <div class="bg-gray-800 rounded-xl overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-700"><tr><th class="p-4 text-left">เกม</th><th class="p-4">แพ็คเกจ</th><th class="p-4">จำนวน</th><th class="p-4">ID ผู้เล่น</th><th class="p-4">สถานะ</th><th class="p-4">วันที่</th></tr></thead>
            <tbody>
            <?php while($t = $txns->fetch_assoc()): ?>
            <tr class="border-t border-gray-700">
                <td class="p-4"><?php echo htmlspecialchars($t['game_name']); ?></td>
                <td class="p-4 text-center"><?php echo htmlspecialchars($t['package_name']); ?></td>
                <td class="p-4 text-center text-indigo-400">฿<?php echo number_format($t['amount'],2); ?></td>
                <td class="p-4 text-center"><?php echo htmlspecialchars($t['player_id']); ?></td>
                <td class="p-4 text-center"><span class="px-2 py-1 rounded text-sm <?php echo $t['status']=='completed'?'bg-green-600':'bg-yellow-600'; ?>"><?php echo $t['status']; ?></span></td>
                <td class="p-4 text-center text-gray-400"><?php echo $t['created_at']; ?></td>
            </tr>
            <?php endwhile; ?>
            <?php if($txns->num_rows == 0): ?><tr><td colspan="6" class="p-8 text-center text-gray-500">ยังไม่มีประวัติการเติม</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body></html>
