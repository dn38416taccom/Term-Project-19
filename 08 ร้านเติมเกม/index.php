<?php
require_once 'config/database.php';

// Get active games
$games = $conn->query("SELECT * FROM games WHERE status = 'active' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ghost Gaming - ร้านเติมเกมออนไลน์</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'kanit': ['Kanit', 'sans-serif'],
                    },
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
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .game-card {
            transition: all 0.3s ease;
        }
        .game-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(99, 102, 241, 0.3);
        }
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        @keyframes floating {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        .glow {
            box-shadow: 0 0 20px rgba(99, 102, 241, 0.5);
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
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <div class="flex items-center space-x-3">
                            <span class="text-gray-300">
                                <i class="fas fa-wallet mr-1"></i>
                                ฿<?php echo number_format($_SESSION['balance'] ?? 0, 2); ?>
                            </span>
                            <span class="text-gray-300">สวัสดี, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                            <?php if ($_SESSION['role'] == 'admin'): ?>
                                <a href="admin/index.php" class="bg-gradient-to-r from-yellow-500 to-orange-500 px-4 py-2 rounded-lg font-medium hover:opacity-90 transition">
                                    <i class="fas fa-crown mr-1"></i> Admin
                                </a>
                            <?php endif; ?>
                            <a href="deposit.php" class="bg-green-600 px-4 py-2 rounded-lg font-medium hover:bg-green-700 transition">
                                <i class="fas fa-wallet mr-1"></i> เติมเงิน
                            </a>
                            <a href="history.php" class="bg-gray-700 px-4 py-2 rounded-lg font-medium hover:bg-gray-600 transition">
                                <i class="fas fa-history mr-1"></i> ประวัติ
                            </a>
                            <a href="auth/logout.php" class="bg-red-600 px-4 py-2 rounded-lg font-medium hover:bg-red-700 transition">
                                <i class="fas fa-sign-out-alt mr-1"></i> ออก
                            </a>
                        </div>
                    <?php else: ?>
                        <a href="auth/login.php" class="bg-gradient-to-r from-primary to-secondary px-6 py-2 rounded-lg font-medium hover:opacity-90 transition glow">
                            <i class="fas fa-sign-in-alt mr-1"></i> เข้าสู่ระบบ
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="pt-24 pb-12 gradient-bg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center py-16">
                <h1 class="text-5xl md:text-6xl font-bold mb-6 floating">
                    🎮 ร้านเติมเกมออนไลน์
                </h1>
                <p class="text-xl text-white/80 mb-8 max-w-2xl mx-auto">
                    เติมเกมง่าย รวดเร็ว ปลอดภัย ราคาถูกที่สุด!
                </p>
                <div class="flex justify-center space-x-4">
                    <div class="glass px-6 py-3 rounded-xl">
                        <i class="fas fa-bolt text-yellow-400 mr-2"></i>
                        เติมไว 24 ชม.
                    </div>
                    <div class="glass px-6 py-3 rounded-xl">
                        <i class="fas fa-shield-alt text-green-400 mr-2"></i>
                        ปลอดภัย 100%
                    </div>
                    <div class="glass px-6 py-3 rounded-xl">
                        <i class="fas fa-headset text-blue-400 mr-2"></i>
                        Support ตลอด
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Games Section -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center mb-12">
                <i class="fas fa-fire text-orange-500 mr-2"></i>
                เกมยอดนิยม
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6">
                <?php while ($game = $games->fetch_assoc()): ?>
                <a href="topup.php?id=<?php echo $game['id']; ?>" class="game-card bg-dark rounded-2xl overflow-hidden border border-white/10">
                    <div class="aspect-square overflow-hidden">
                        <img src="<?php echo htmlspecialchars($game['image']); ?>" 
                             alt="<?php echo htmlspecialchars($game['name']); ?>"
                             class="w-full h-full object-cover"
                             onerror="this.src='https://via.placeholder.com/300x300?text=Game'">
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-lg mb-2"><?php echo htmlspecialchars($game['name']); ?></h3>
                        <p class="text-gray-400 text-sm mb-3"><?php echo htmlspecialchars($game['description']); ?></p>
                        <button class="w-full bg-gradient-to-r from-primary to-secondary py-2 rounded-lg font-medium hover:opacity-90 transition">
                            <i class="fas fa-coins mr-1"></i> เติมเลย
                        </button>
                    </div>
                </a>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-16 bg-dark">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center mb-12">ทำไมต้องเลือกเรา?</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-8 glass rounded-2xl">
                    <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-r from-green-400 to-emerald-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-check-circle text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">เติมง่าย รวดเร็ว</h3>
                    <p class="text-gray-400">เติมเกมได้ทันที เพียงไม่กี่คลิก ไม่ต้องรอนาน</p>
                </div>
                <div class="text-center p-8 glass rounded-2xl">
                    <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-r from-blue-400 to-cyan-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-lock text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">ปลอดภัย 100%</h3>
                    <p class="text-gray-400">ระบบรักษาความปลอดภัยสูงสุด ข้อมูลไม่รั่วไหล</p>
                </div>
                <div class="text-center p-8 glass rounded-2xl">
                    <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-r from-purple-400 to-pink-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-tags text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">ราคาถูกที่สุด</h3>
                    <p class="text-gray-400">การันตีราคาถูกที่สุด เติมเกมคุ้มค่า</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-darker border-t border-white/10 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="flex justify-center items-center space-x-2 mb-4">
                <i class="fas fa-gamepad text-2xl text-primary"></i>
                <span class="text-xl font-bold">Ghost Gaming</span>
            </div>
            <p class="text-gray-400">© 2025 Ghost Gaming. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
