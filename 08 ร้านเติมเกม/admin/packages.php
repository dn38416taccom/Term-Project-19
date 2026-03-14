<?php
session_start();
require_once '../config/database.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') { header("Location: ../auth/login.php"); exit(); }

$success = '';
$error = '';

// Get all games for dropdown
$games = $conn->query("SELECT * FROM games ORDER BY name");

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'add') {
        $game_id = intval($_POST['game_id']);
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $price = floatval($_POST['price']);
        
        if (empty($name) || $price <= 0) {
            $error = 'กรุณากรอกข้อมูลให้ครบถ้วน';
        } else {
            $stmt = $conn->prepare("INSERT INTO packages (game_id, name, description, price) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("issd", $game_id, $name, $description, $price);
            if ($stmt->execute()) {
                $success = 'เพิ่มแพ็คเกจสำเร็จ!';
            } else {
                $error = 'เกิดข้อผิดพลาด';
            }
        }
    } elseif ($action == 'edit') {
        $id = intval($_POST['id']);
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $price = floatval($_POST['price']);
        $status = $_POST['status'];
        
        $stmt = $conn->prepare("UPDATE packages SET name = ?, description = ?, price = ?, status = ? WHERE id = ?");
        $stmt->bind_param("ssdsi", $name, $description, $price, $status, $id);
        if ($stmt->execute()) {
            $success = 'อัพเดทแพ็คเกจสำเร็จ!';
        } else {
            $error = 'เกิดข้อผิดพลาด';
        }
    } elseif ($action == 'delete') {
        $id = intval($_POST['id']);
        $conn->query("DELETE FROM packages WHERE id = $id");
        $success = 'ลบแพ็คเกจสำเร็จ!';
    }
}

// Get selected game (default to first game)
$selected_game_id = isset($_GET['game_id']) ? intval($_GET['game_id']) : 0;
if ($selected_game_id == 0) {
    $first_game = $conn->query("SELECT id FROM games LIMIT 1")->fetch_assoc();
    $selected_game_id = $first_game['id'] ?? 0;
}

// Get packages for selected game
$packages = $conn->query("SELECT * FROM packages WHERE game_id = $selected_game_id ORDER BY price ASC");

// Get selected game info
$current_game = $conn->query("SELECT * FROM games WHERE id = $selected_game_id")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการแพ็คเกจ - Ghost Gaming Admin</title>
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
        <a href="deposits.php" class="text-gray-300 hover:text-white">
            <i class="fas fa-money-bill-wave mr-1"></i>เติมเงิน
        </a>
        <a href="../auth/logout.php" class="text-red-400">
            <i class="fas fa-sign-out-alt mr-1"></i>ออก
        </a>
    </div>
</nav>

<div class="max-w-6xl mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6">
        <i class="fas fa-box text-purple-400 mr-3"></i>จัดการแพ็คเกจเติมเกม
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

    <!-- Game Selection -->
    <div class="bg-gray-800 rounded-xl p-6 mb-6">
        <label class="block text-gray-400 mb-2">เลือกเกม</label>
        <div class="flex gap-4">
            <select id="gameSelect" onchange="location.href='packages.php?game_id='+this.value" 
                    class="flex-1 bg-gray-700 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <?php 
                $games_list = $conn->query("SELECT * FROM games ORDER BY name");
                while ($g = $games_list->fetch_assoc()): 
                ?>
                <option value="<?php echo $g['id']; ?>" <?php echo $g['id'] == $selected_game_id ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($g['name']); ?>
                </option>
                <?php endwhile; ?>
            </select>
            <button onclick="document.getElementById('addModal').classList.remove('hidden');document.getElementById('addModal').classList.add('flex');" 
                    class="bg-green-600 hover:bg-green-700 px-6 py-3 rounded-xl transition">
                <i class="fas fa-plus mr-2"></i>เพิ่มแพ็คเกจ
            </button>
        </div>
    </div>

    <!-- Current Game Info -->
    <?php if ($current_game): ?>
    <div class="bg-gray-800 rounded-xl p-4 mb-6 flex items-center gap-4">
        <img src="<?php echo $current_game['image']; ?>" class="w-16 h-16 rounded-lg object-cover" 
             onerror="this.src='https://via.placeholder.com/64'">
        <div>
            <h2 class="text-xl font-bold"><?php echo htmlspecialchars($current_game['name']); ?></h2>
            <p class="text-gray-400 text-sm"><?php echo $packages->num_rows; ?> แพ็คเกจ</p>
        </div>
    </div>
    <?php endif; ?>

    <!-- Packages Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php while ($pkg = $packages->fetch_assoc()): ?>
        <div class="bg-gray-800 rounded-xl p-6 border border-gray-700 <?php echo $pkg['status'] == 'inactive' ? 'opacity-50' : ''; ?>">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h3 class="text-lg font-bold"><?php echo htmlspecialchars($pkg['name']); ?></h3>
                    <p class="text-gray-400 text-sm"><?php echo htmlspecialchars($pkg['description']); ?></p>
                </div>
                <span class="px-2 py-1 rounded text-xs <?php echo $pkg['status'] == 'active' ? 'bg-green-600' : 'bg-red-600'; ?>">
                    <?php echo $pkg['status'] == 'active' ? 'เปิด' : 'ปิด'; ?>
                </span>
            </div>
            <div class="text-3xl font-bold text-indigo-400 mb-4">฿<?php echo number_format($pkg['price'], 0); ?></div>
            <div class="flex gap-2">
                <button onclick="openEditModal(<?php echo htmlspecialchars(json_encode($pkg)); ?>)" 
                        class="flex-1 bg-blue-600 hover:bg-blue-700 py-2 rounded-lg transition">
                    <i class="fas fa-edit mr-1"></i>แก้ไข
                </button>
                <form method="POST" class="flex-1" onsubmit="return confirm('ลบแพ็คเกจนี้?')">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?php echo $pkg['id']; ?>">
                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 py-2 rounded-lg transition">
                        <i class="fas fa-trash mr-1"></i>ลบ
                    </button>
                </form>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <?php if ($packages->num_rows == 0): ?>
    <div class="text-center py-16 text-gray-400">
        <i class="fas fa-box-open text-6xl mb-4"></i>
        <p class="text-xl">ยังไม่มีแพ็คเกจสำหรับเกมนี้</p>
        <p>คลิก "เพิ่มแพ็คเกจ" เพื่อเริ่มต้น</p>
    </div>
    <?php endif; ?>
</div>

<!-- Add Package Modal -->
<div id="addModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-gray-800 rounded-2xl p-8 max-w-md w-full mx-4 border border-gray-700">
        <h3 class="text-2xl font-bold mb-6">
            <i class="fas fa-plus-circle text-green-400 mr-2"></i>เพิ่มแพ็คเกจใหม่
        </h3>
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="game_id" value="<?php echo $selected_game_id; ?>">
            
            <div class="mb-4">
                <label class="block text-gray-400 mb-2">ชื่อแพ็คเกจ *</label>
                <input type="text" name="name" required
                       class="w-full bg-gray-700 border border-gray-600 rounded-xl px-4 py-3 focus:border-indigo-500 focus:outline-none"
                       placeholder="เช่น แพ็คเกจ S - 50 เพชร">
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-400 mb-2">รายละเอียด</label>
                <input type="text" name="description"
                       class="w-full bg-gray-700 border border-gray-600 rounded-xl px-4 py-3 focus:border-indigo-500 focus:outline-none"
                       placeholder="เช่น 50 เพชร + โบนัส 10%">
            </div>
            
            <div class="mb-6">
                <label class="block text-gray-400 mb-2">ราคา (บาท) *</label>
                <input type="number" name="price" step="0.01" min="1" required
                       class="w-full bg-gray-700 border border-gray-600 rounded-xl px-4 py-3 focus:border-indigo-500 focus:outline-none"
                       placeholder="เช่น 35">
            </div>
            
            <div class="flex gap-3">
                <button type="button" onclick="document.getElementById('addModal').classList.add('hidden');document.getElementById('addModal').classList.remove('flex');" 
                        class="flex-1 bg-gray-700 hover:bg-gray-600 py-3 rounded-xl transition">
                    ยกเลิก
                </button>
                <button type="submit" class="flex-1 bg-green-600 hover:bg-green-700 py-3 rounded-xl font-semibold transition">
                    <i class="fas fa-plus mr-2"></i>เพิ่ม
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Package Modal -->
<div id="editModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-gray-800 rounded-2xl p-8 max-w-md w-full mx-4 border border-gray-700">
        <h3 class="text-2xl font-bold mb-6">
            <i class="fas fa-edit text-blue-400 mr-2"></i>แก้ไขแพ็คเกจ
        </h3>
        <form method="POST">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="edit_id">
            
            <div class="mb-4">
                <label class="block text-gray-400 mb-2">ชื่อแพ็คเกจ *</label>
                <input type="text" name="name" id="edit_name" required
                       class="w-full bg-gray-700 border border-gray-600 rounded-xl px-4 py-3 focus:border-indigo-500 focus:outline-none">
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-400 mb-2">รายละเอียด</label>
                <input type="text" name="description" id="edit_description"
                       class="w-full bg-gray-700 border border-gray-600 rounded-xl px-4 py-3 focus:border-indigo-500 focus:outline-none">
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-400 mb-2">ราคา (บาท) *</label>
                <input type="number" name="price" id="edit_price" step="0.01" min="1" required
                       class="w-full bg-gray-700 border border-gray-600 rounded-xl px-4 py-3 focus:border-indigo-500 focus:outline-none">
            </div>
            
            <div class="mb-6">
                <label class="block text-gray-400 mb-2">สถานะ</label>
                <select name="status" id="edit_status"
                        class="w-full bg-gray-700 border border-gray-600 rounded-xl px-4 py-3 focus:border-indigo-500 focus:outline-none">
                    <option value="active">เปิดใช้งาน</option>
                    <option value="inactive">ปิดใช้งาน</option>
                </select>
            </div>
            
            <div class="flex gap-3">
                <button type="button" onclick="document.getElementById('editModal').classList.add('hidden');document.getElementById('editModal').classList.remove('flex');" 
                        class="flex-1 bg-gray-700 hover:bg-gray-600 py-3 rounded-xl transition">
                    ยกเลิก
                </button>
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 py-3 rounded-xl font-semibold transition">
                    <i class="fas fa-save mr-2"></i>บันทึก
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(pkg) {
    document.getElementById('edit_id').value = pkg.id;
    document.getElementById('edit_name').value = pkg.name;
    document.getElementById('edit_description').value = pkg.description || '';
    document.getElementById('edit_price').value = pkg.price;
    document.getElementById('edit_status').value = pkg.status;
    document.getElementById('editModal').classList.remove('hidden');
    document.getElementById('editModal').classList.add('flex');
}
</script>
</body>
</html>
