<?php
require_once '../config/database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error = 'กรุณากรอกข้อมูลให้ครบ';
    } else {
        $stmt = $conn->prepare("SELECT id, username, password, role, balance FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['balance'] = $user['balance'];
                
                if ($user['role'] == 'admin') {
                    header("Location: ../admin/index.php");
                } else {
                    header("Location: ../index.php");
                }
                exit();
            } else {
                $error = 'รหัสผ่านไม่ถูกต้อง';
            }
        } else {
            $error = 'ไม่พบชื่อผู้ใช้นี้';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ - Ghost Gaming</title>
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
        
        <!-- Login Form -->
        <div class="gradient-border">
            <div class="bg-dark rounded-2xl p-8">
                <h2 class="text-2xl font-bold text-center mb-6">
                    <i class="fas fa-sign-in-alt mr-2"></i>เข้าสู่ระบบ
                </h2>
                
                <?php if ($error): ?>
                <div class="bg-red-500/20 border border-red-500 text-red-400 px-4 py-3 rounded-lg mb-4">
                    <i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?>
                </div>
                <?php endif; ?>
                
                <form method="POST" class="space-y-6">
                    <div>
                        <label class="block text-gray-300 mb-2">
                            <i class="fas fa-user mr-2"></i>ชื่อผู้ใช้
                        </label>
                        <input type="text" name="username" required
                               class="w-full bg-darker border border-white/20 rounded-lg px-4 py-3 focus:outline-none focus:border-primary transition"
                               placeholder="กรอกชื่อผู้ใช้">
                    </div>
                    
                    <div>
                        <label class="block text-gray-300 mb-2">
                            <i class="fas fa-lock mr-2"></i>รหัสผ่าน
                        </label>
                        <input type="password" name="password" required
                               class="w-full bg-darker border border-white/20 rounded-lg px-4 py-3 focus:outline-none focus:border-primary transition"
                               placeholder="กรอกรหัสผ่าน">
                    </div>
                    
                    <button type="submit" 
                            class="w-full bg-gradient-to-r from-primary to-secondary py-3 rounded-lg font-semibold hover:opacity-90 transition transform hover:scale-105">
                        <i class="fas fa-sign-in-alt mr-2"></i>เข้าสู่ระบบ
                    </button>
                </form>
                
                <div class="mt-6 text-center">
                    <p class="text-gray-400">
                        ยังไม่มีบัญชี? 
                        <a href="register.php" class="text-primary hover:text-secondary transition">สมัครสมาชิก</a>
                    </p>
                </div>
                
                <div class="mt-4 text-center text-sm text-gray-500">
                    <p>Admin: admin / admin123</p>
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
