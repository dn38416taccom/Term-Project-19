<?php
require_once 'config/database.php';
if (!isset($_GET['id'])) { header("Location: index.php"); exit(); }
$game_id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM games WHERE id = ? AND status = 'active'");
$stmt->bind_param("i", $game_id);
$stmt->execute();
$game = $stmt->get_result()->fetch_assoc();
if (!$game) { header("Location: index.php"); exit(); }

// Get packages from database
$pkg_stmt = $conn->prepare("SELECT * FROM packages WHERE game_id = ? AND status = 'active' ORDER BY price ASC");
$pkg_stmt->bind_param("i", $game_id);
$pkg_stmt->execute();
$packages_result = $pkg_stmt->get_result();
$packages = [];
while ($p = $packages_result->fetch_assoc()) {
    $packages[] = $p;
}

$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_SESSION['user_id'])) { header("Location: auth/login.php"); exit(); }
    $player_id = trim($_POST['player_id']);
    $pkg_id = intval($_POST['package']);
    
    // Find selected package
    $selected_pkg = null;
    foreach ($packages as $p) {
        if ($p['id'] == $pkg_id) {
            $selected_pkg = $p;
            break;
        }
    }
    
    if (empty($player_id)) { $error = 'กรุณากรอก ID ในเกม'; }
    elseif (!$selected_pkg) { $error = 'แพ็คเกจไม่ถูกต้อง'; }
    else {
        $u = $conn->query("SELECT balance FROM users WHERE id = " . $_SESSION['user_id'])->fetch_assoc();
        if ($u['balance'] < $selected_pkg['price']) { $error = 'ยอดเงินไม่เพียงพอ กรุณาเติมเงินก่อน'; }
        else {
            $nb = $u['balance'] - $selected_pkg['price'];
            $conn->query("UPDATE users SET balance = $nb WHERE id = " . $_SESSION['user_id']);
            $st = $conn->prepare("INSERT INTO transactions (user_id,game_id,package_name,amount,player_id,status) VALUES (?,?,?,?,?,'completed')");
            $st->bind_param("iisds", $_SESSION['user_id'], $game_id, $selected_pkg['name'], $selected_pkg['price'], $player_id);
            $st->execute();
            $_SESSION['balance'] = $nb;
            $success = 'เติมสำเร็จ! ระบบได้เติมไอเทมเข้าบัญชีเกมของคุณแล้ว';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เติม <?php echo $game['name']; ?> - Ghost Gaming</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { 'kanit': ['Kanit', 'sans-serif'] },
                    colors: {
                        primary: '#6366f1',
                        secondary: '#8b5cf6',
                        dark: '#0f0f23',
                        darker: '#070714',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Kanit', sans-serif; }
        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .pkg-card {
            transition: all 0.3s ease;
        }
        .pkg-card:hover {
            transform: translateY(-5px);
        }
        .selected {
            border-color: #6366f1 !important;
            background: rgba(99, 102, 241, 0.2) !important;
            box-shadow: 0 0 20px rgba(99, 102, 241, 0.4);
        }
    </style>
</head>
<body class="bg-darker min-h-screen text-white">
<!-- Navbar -->
<nav class="bg-dark/80 backdrop-blur-md fixed w-full z-50 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <a href="index.php" class="flex items-center space-x-2">
                <i class="fas fa-gamepad text-2xl text-primary"></i>
                <span class="text-xl font-bold bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">Ghost Gaming</span>
            </a>
            <div class="flex items-center space-x-4">
                <?php if(isset($_SESSION['user_id'])): ?>
                <span class="text-gray-300">
                    <i class="fas fa-wallet mr-1"></i>
                    ฿<?php echo number_format($_SESSION['balance'], 2); ?>
                </span>
                <a href="deposit.php" class="bg-green-600 hover:bg-green-700 px-4 py-2 rounded-lg transition">
                    <i class="fas fa-plus mr-1"></i>เติมเงิน
                </a>
                <a href="auth/logout.php" class="text-red-400 hover:text-red-300">
                    <i class="fas fa-sign-out-alt mr-1"></i>ออก
                </a>
                <?php else: ?>
                <a href="auth/login.php" class="bg-primary hover:bg-primary/80 px-6 py-2 rounded-lg transition">
                    เข้าสู่ระบบ
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<div class="pt-24 pb-16">
    <div class="max-w-4xl mx-auto px-4">
        <!-- Game Info -->
        <div class="glass rounded-2xl p-6 mb-8 flex items-center gap-6">
            <img src="<?php echo $game['image']; ?>" class="w-24 h-24 rounded-xl object-cover shadow-lg" 
                 onerror="this.src='https://via.placeholder.com/96'">
            <div>
                <h1 class="text-3xl font-bold mb-2"><?php echo htmlspecialchars($game['name']); ?></h1>
                <p class="text-gray-400"><?php echo htmlspecialchars($game['description']); ?></p>
            </div>
        </div>

        <?php if($error): ?>
        <div class="bg-red-600/20 border border-red-500 text-red-400 px-6 py-4 rounded-xl mb-6">
            <i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?>
        </div>
        <?php endif; ?>

        <?php if($success): ?>
        <div class="bg-green-600/20 border border-green-500 text-green-400 px-6 py-4 rounded-xl mb-6">
            <i class="fas fa-check-circle mr-2"></i><?php echo $success; ?>
        </div>
        <?php endif; ?>

        <?php if (count($packages) == 0): ?>
        <div class="glass rounded-2xl p-12 text-center">
            <i class="fas fa-box-open text-6xl text-gray-500 mb-4"></i>
            <h2 class="text-2xl font-bold mb-2">ยังไม่มีแพ็คเกจ</h2>
            <p class="text-gray-400">ขณะนี้ยังไม่มีแพ็คเกจสำหรับเกมนี้</p>
            <a href="index.php" class="inline-block mt-6 bg-primary px-6 py-3 rounded-xl">กลับหน้าหลัก</a>
        </div>
        <?php else: ?>
        <form method="POST">
            <!-- Player ID Input -->
            <div class="glass rounded-2xl p-6 mb-6">
                <label class="block text-lg font-semibold mb-3">
                    <i class="fas fa-user text-primary mr-2"></i>ID ในเกม
                </label>
                <input type="text" name="player_id" required
                       class="w-full bg-gray-800/50 border border-gray-700 rounded-xl px-4 py-4 text-lg focus:border-primary focus:outline-none transition"
                       placeholder="กรอก ID หรือ UID ในเกม">
                <p class="text-gray-400 text-sm mt-2">
                    <i class="fas fa-info-circle mr-1"></i>กรุณาตรวจสอบ ID ให้ถูกต้องก่อนทำรายการ
                </p>
            </div>

            <!-- Package Selection -->
            <div class="glass rounded-2xl p-6 mb-6">
                <label class="block text-lg font-semibold mb-4">
                    <i class="fas fa-box text-secondary mr-2"></i>เลือกแพ็คเกจ
                </label>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <?php foreach($packages as $p): ?>
                    <label class="pkg-card cursor-pointer bg-gray-800/50 border-2 border-gray-700 rounded-xl p-5 text-center relative overflow-hidden"
                           onclick="document.querySelectorAll('.pkg-card').forEach(e=>e.classList.remove('selected'));this.classList.add('selected')">
                        <input type="radio" name="package" value="<?php echo $p['id']; ?>" class="hidden" required>
                        <div class="font-bold text-lg mb-1"><?php echo htmlspecialchars($p['name']); ?></div>
                        <?php if ($p['description']): ?>
                        <div class="text-gray-400 text-sm mb-2"><?php echo htmlspecialchars($p['description']); ?></div>
                        <?php endif; ?>
                        <div class="text-2xl font-bold text-primary">฿<?php echo number_format($p['price'], 0); ?></div>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full bg-gradient-to-r from-primary to-secondary py-5 rounded-xl text-xl font-bold hover:opacity-90 transition shadow-lg shadow-primary/30">
                <i class="fas fa-coins mr-2"></i>เติมเลย
            </button>
        </form>
        <?php endif; ?>

        <!-- Back Button -->
        <a href="index.php" class="block text-center mt-6 text-gray-400 hover:text-white transition">
            <i class="fas fa-arrow-left mr-2"></i>กลับหน้าหลัก
        </a>
    </div>
</div>

<!-- Footer -->
<footer class="bg-dark border-t border-white/10 py-8">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <p class="text-gray-400">© 2025 Ghost Gaming. All rights reserved.</p>
    </div>
</footer>
</body>
</html>
