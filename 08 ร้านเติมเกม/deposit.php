<?php
require_once 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Handle deposit form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $amount = floatval($_POST['amount']);
    
    if ($amount < 10) {
        $error = 'จำนวนเงินขั้นต่ำ 10 บาท';
    } else {
        // Handle slip upload
        $slip_path = null;
        if (isset($_FILES['slip']) && $_FILES['slip']['error'] == 0) {
            $upload_dir = 'uploads/slips/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_ext = strtolower(pathinfo($_FILES['slip']['name'], PATHINFO_EXTENSION));
            $allowed_exts = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (in_array($file_ext, $allowed_exts)) {
                $file_name = 'slip_' . $user_id . '_' . time() . '.' . $file_ext;
                $slip_path = $upload_dir . $file_name;
                
                if (!move_uploaded_file($_FILES['slip']['tmp_name'], $slip_path)) {
                    $error = 'ไม่สามารถอัพโหลดสลิปได้';
                }
            } else {
                $error = 'รูปแบบไฟล์ไม่ถูกต้อง (รองรับ: jpg, jpeg, png, gif)';
            }
        }
        
        if (empty($error)) {
            $stmt = $conn->prepare("INSERT INTO deposits (user_id, amount, slip_image) VALUES (?, ?, ?)");
            $stmt->bind_param("ids", $user_id, $amount, $slip_path);
            
            if ($stmt->execute()) {
                $success = 'ส่งคำขอเติมเงินสำเร็จ! กรุณารอการตรวจสอบจากแอดมิน';
            } else {
                $error = 'เกิดข้อผิดพลาด กรุณาลองใหม่อีกครั้ง';
            }
        }
    }
}

// Get user's deposit history
$deposits = $conn->prepare("SELECT * FROM deposits WHERE user_id = ? ORDER BY created_at DESC LIMIT 10");
$deposits->bind_param("i", $user_id);
$deposits->execute();
$deposit_history = $deposits->get_result();

// Get current balance
$user = $conn->query("SELECT balance FROM users WHERE id = $user_id")->fetch_assoc();
$_SESSION['balance'] = $user['balance'];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เติมเงิน - Ghost Gaming</title>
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
        .glow { box-shadow: 0 0 20px rgba(99, 102, 241, 0.5); }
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
                    <span class="text-gray-300">
                        <i class="fas fa-wallet mr-1"></i>
                        ฿<?php echo number_format($_SESSION['balance'], 2); ?>
                    </span>
                    <a href="index.php" class="text-gray-300 hover:text-white">หน้าหลัก</a>
                    <a href="history.php" class="text-gray-300 hover:text-white">ประวัติ</a>
                    <a href="auth/logout.php" class="bg-red-600 px-4 py-2 rounded-lg font-medium hover:bg-red-700 transition">
                        <i class="fas fa-sign-out-alt mr-1"></i> ออก
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="pt-24 pb-16">
        <div class="max-w-4xl mx-auto px-4">
            <!-- Page Title -->
            <div class="text-center mb-10">
                <h1 class="text-4xl font-bold mb-4">
                    <i class="fas fa-wallet text-green-400 mr-3"></i>เติมเงินเข้าระบบ
                </h1>
                <p class="text-gray-400">เติมเงินเพื่อใช้บริการเติมเกม</p>
            </div>

            <!-- Current Balance -->
            <div class="glass rounded-2xl p-6 mb-8 text-center">
                <p class="text-gray-400 mb-2">ยอดเงินคงเหลือ</p>
                <p class="text-5xl font-bold text-green-400">฿<?php echo number_format($_SESSION['balance'], 2); ?></p>
            </div>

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

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Deposit Form -->
                <div class="glass rounded-2xl p-8">
                    <h2 class="text-2xl font-bold mb-6">
                        <i class="fas fa-plus-circle text-primary mr-2"></i>เติมเงิน
                    </h2>
                    
                    <!-- Bank Info -->
                    <div class="bg-blue-600/20 border border-blue-500 rounded-xl p-4 mb-6">
                        <h3 class="font-semibold text-blue-400 mb-3">
                            <i class="fas fa-university mr-2"></i>โอนเงินมาที่
                        </h3>
                        <div class="space-y-2 text-sm">
                            <p><span class="text-gray-400">ธนาคาร:</span> กสิกรไทย</p>
                            <p><span class="text-gray-400">เลขบัญชี:</span> <span class="font-mono text-lg">123-4-56789-0</span></p>
                            <p><span class="text-gray-400">ชื่อบัญชี:</span> Ghost Gaming Shop</p>
                        </div>
                    </div>

                    <form method="POST" enctype="multipart/form-data" class="space-y-6">
                        <div>
                            <label class="block text-gray-400 mb-2">จำนวนเงิน (บาท) *</label>
                            <input type="number" name="amount" min="10" step="1" required
                                   class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-3 focus:border-primary focus:outline-none"
                                   placeholder="ขั้นต่ำ 10 บาท">
                        </div>

                        <!-- Quick Amount Buttons -->
                        <div>
                            <label class="block text-gray-400 mb-2">เลือกจำนวน</label>
                            <div class="grid grid-cols-3 gap-3">
                                <?php foreach ([50, 100, 200, 300, 500, 1000] as $amt): ?>
                                <button type="button" onclick="document.querySelector('input[name=amount]').value=<?php echo $amt; ?>"
                                        class="bg-gray-700 hover:bg-primary py-2 rounded-lg transition">
                                    ฿<?php echo $amt; ?>
                                </button>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div>
                            <label class="block text-gray-400 mb-2">อัพโหลดสลิปโอนเงิน *</label>
                            <input type="file" name="slip" accept="image/*" required
                                   class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-3 focus:border-primary focus:outline-none file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-primary file:text-white file:cursor-pointer">
                        </div>

                        <button type="submit" class="w-full bg-gradient-to-r from-green-500 to-emerald-600 py-4 rounded-xl font-semibold text-lg hover:opacity-90 transition glow">
                            <i class="fas fa-paper-plane mr-2"></i>ส่งคำขอเติมเงิน
                        </button>
                    </form>
                </div>

                <!-- Deposit History -->
                <div class="glass rounded-2xl p-8">
                    <h2 class="text-2xl font-bold mb-6">
                        <i class="fas fa-history text-secondary mr-2"></i>ประวัติการเติมเงิน
                    </h2>
                    
                    <?php if ($deposit_history->num_rows > 0): ?>
                    <div class="space-y-4">
                        <?php while ($deposit = $deposit_history->fetch_assoc()): ?>
                        <div class="bg-gray-800/50 rounded-xl p-4 border border-gray-700">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="text-xl font-semibold text-green-400">+฿<?php echo number_format($deposit['amount'], 2); ?></p>
                                    <p class="text-gray-400 text-sm mt-1">
                                        <?php echo date('d/m/Y H:i', strtotime($deposit['created_at'])); ?>
                                    </p>
                                </div>
                                <span class="px-3 py-1 rounded-full text-xs font-medium
                                    <?php 
                                    switch($deposit['status']) {
                                        case 'pending': echo 'bg-yellow-600/20 text-yellow-400'; break;
                                        case 'approved': echo 'bg-green-600/20 text-green-400'; break;
                                        case 'rejected': echo 'bg-red-600/20 text-red-400'; break;
                                    }
                                    ?>">
                                    <?php 
                                    switch($deposit['status']) {
                                        case 'pending': echo '<i class="fas fa-clock mr-1"></i>รอตรวจสอบ'; break;
                                        case 'approved': echo '<i class="fas fa-check mr-1"></i>อนุมัติแล้ว'; break;
                                        case 'rejected': echo '<i class="fas fa-times mr-1"></i>ปฏิเสธ'; break;
                                    }
                                    ?>
                                </span>
                            </div>
                            <?php if ($deposit['admin_note']): ?>
                            <p class="text-gray-400 text-sm mt-2">
                                <i class="fas fa-comment mr-1"></i><?php echo htmlspecialchars($deposit['admin_note']); ?>
                            </p>
                            <?php endif; ?>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-10 text-gray-400">
                        <i class="fas fa-inbox text-4xl mb-4"></i>
                        <p>ยังไม่มีประวัติการเติมเงิน</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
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
