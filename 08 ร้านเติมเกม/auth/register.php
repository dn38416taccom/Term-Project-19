<?php
require_once '../config/database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($username) || empty($email) || empty($password)) {
        $error = 'กรุณากรอกข้อมูลให้ครบ';
    } elseif ($password !== $confirm_password) {
        $error = 'รหัสผ่านไม่ตรงกัน';
    } elseif (strlen($password) < 6) {
        $error = 'รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร';
    } else {
        // Check if username exists
        $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $check->bind_param("s", $username);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $error = 'ชื่อผู้ใช้นี้ถูกใช้แล้ว';
        } else {
            // Check if email exists
            $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $check->bind_param("s", $email);
            $check->execute();
            if ($check->get_result()->num_rows > 0) {
                $error = 'อีเมลนี้ถูกใช้แล้ว';
            } else {
                // Create user
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO users (username, email, phone, password) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssss", $username, $email, $phone, $hashed_password);
                
                if ($stmt->execute()) {
                    $success = 'สมัครสมาชิกสำเร็จ! กรุณาเข้าสู่ระบบ';
                } else {
                    $error = 'เกิดข้อผิดพลาด กรุณาลองใหม่';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สมัครสมาชิก - Ghost Gaming</title>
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
        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .gradient-border {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 2px;
            border-radius: 1rem;
        }
    </style>
</head>
<body class="bg-darker min-h-screen flex items-center justify-center text-white p-4">
    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
            <a href="../index.php" class="inline-flex items-center space-x-2">
                <i class="fas fa-gamepad text-4xl text-primary"></i>
                <span class="text-3xl font-bold bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">Ghost Gaming</span>
            </a>
        </div>
        
        <!-- Register Form -->
        <div class="gradient-border">
            <div class="bg-dark rounded-2xl p-8">
                <h2 class="text-2xl font-bold text-center mb-6">
                    <i class="fas fa-user-plus mr-2"></i>สมัครสมาชิก
                </h2>
                
                <?php if ($error): ?>
                <div class="bg-red-500/20 border border-red-500 text-red-400 px-4 py-3 rounded-lg mb-4">
                    <i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?>
                </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                <div class="bg-green-500/20 border border-green-500 text-green-400 px-4 py-3 rounded-lg mb-4">
                    <i class="fas fa-check-circle mr-2"></i><?php echo $success; ?>
                    <a href="login.php" class="underline ml-2">เข้าสู่ระบบเลย</a>
                </div>
                <?php endif; ?>
                
                <form method="POST" class="space-y-4">
                    <div>
                        <label class="block text-gray-300 mb-2">
                            <i class="fas fa-user mr-2"></i>ชื่อผู้ใช้ <span class="text-red-400">*</span>
                        </label>
                        <input type="text" name="username" required
                               class="w-full bg-darker border border-white/20 rounded-lg px-4 py-3 focus:outline-none focus:border-primary transition"
                               placeholder="กรอกชื่อผู้ใช้">
                    </div>
                    
                    <div>
                        <label class="block text-gray-300 mb-2">
                            <i class="fas fa-envelope mr-2"></i>อีเมล <span class="text-red-400">*</span>
                        </label>
                        <input type="email" name="email" required
                               class="w-full bg-darker border border-white/20 rounded-lg px-4 py-3 focus:outline-none focus:border-primary transition"
                               placeholder="กรอกอีเมล">
                    </div>
                    
                    <div>
                        <label class="block text-gray-300 mb-2">
                            <i class="fas fa-phone mr-2"></i>เบอร์โทรศัพท์
                        </label>
                        <input type="tel" name="phone"
                               class="w-full bg-darker border border-white/20 rounded-lg px-4 py-3 focus:outline-none focus:border-primary transition"
                               placeholder="กรอกเบอร์โทรศัพท์">
                    </div>
                    
                    <div>
                        <label class="block text-gray-300 mb-2">
                            <i class="fas fa-lock mr-2"></i>รหัสผ่าน <span class="text-red-400">*</span>
                        </label>
                        <input type="password" name="password" required minlength="6"
                               class="w-full bg-darker border border-white/20 rounded-lg px-4 py-3 focus:outline-none focus:border-primary transition"
                               placeholder="กรอกรหัสผ่าน (อย่างน้อย 6 ตัว)">
                    </div>
                    
                    <div>
                        <label class="block text-gray-300 mb-2">
                            <i class="fas fa-lock mr-2"></i>ยืนยันรหัสผ่าน <span class="text-red-400">*</span>
                        </label>
                        <input type="password" name="confirm_password" required
                               class="w-full bg-darker border border-white/20 rounded-lg px-4 py-3 focus:outline-none focus:border-primary transition"
                               placeholder="กรอกรหัสผ่านอีกครั้ง">
                    </div>
                    
                    <button type="submit" 
                            class="w-full bg-gradient-to-r from-primary to-secondary py-3 rounded-lg font-semibold hover:opacity-90 transition transform hover:scale-105">
                        <i class="fas fa-user-plus mr-2"></i>สมัครสมาชิก
                    </button>
                </form>
                
                <div class="mt-6 text-center">
                    <p class="text-gray-400">
                        มีบัญชีแล้ว? 
                        <a href="login.php" class="text-primary hover:text-secondary transition">เข้าสู่ระบบ</a>
                    </p>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-6">
            <a href="../index.php" class="text-gray-400 hover:text-white transition">
                <i class="fas fa-arrow-left mr-2"></i>กลับหน้าหลัก
            </a>
        </div>
    </div>
</body>
</html>
