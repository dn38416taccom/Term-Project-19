<?php
require_once '../config/database.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') { header("Location: ../auth/login.php"); exit(); }
if (!isset($_GET['id'])) { header("Location: index.php"); exit(); }
$id = intval($_GET['id']);
$user = $conn->query("SELECT * FROM users WHERE id = $id")->fetch_assoc();
if (!$user) { header("Location: index.php"); exit(); }
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $balance = floatval($_POST['balance']);
    $role = $_POST['role'];
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET username=?, email=?, password=?, balance=?, role=? WHERE id=?");
        $stmt->bind_param("sssdsi", $username, $email, $password, $balance, $role, $id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET username=?, email=?, balance=?, role=? WHERE id=?");
        $stmt->bind_param("ssdsi", $username, $email, $balance, $role, $id);
    }
    $stmt->execute();
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขผู้ใช้</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit&display=swap" rel="stylesheet">
    <style>body{font-family:'Kanit';}</style>
</head>
<body class="bg-gray-900 min-h-screen text-white">
<nav class="bg-gray-800 p-4"><a href="index.php" class="text-xl font-bold text-indigo-400">← Admin</a></nav>
<div class="max-w-lg mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">แก้ไขผู้ใช้</h1>
    <form method="POST" class="bg-gray-800 rounded-xl p-6">
        <label class="block mb-2">ชื่อผู้ใช้</label>
        <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" class="w-full bg-gray-700 rounded px-4 py-2 mb-4" required>
        <label class="block mb-2">อีเมล</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" class="w-full bg-gray-700 rounded px-4 py-2 mb-4" required>
        <label class="block mb-2">รหัสผ่านใหม่ (เว้นว่างถ้าไม่เปลี่ยน)</label>
        <input type="password" name="password" class="w-full bg-gray-700 rounded px-4 py-2 mb-4">
        <label class="block mb-2">ยอดเงิน</label>
        <input type="number" name="balance" step="0.01" value="<?php echo $user['balance']; ?>" class="w-full bg-gray-700 rounded px-4 py-2 mb-4">
        <label class="block mb-2">Role</label>
        <select name="role" class="w-full bg-gray-700 rounded px-4 py-2 mb-4">
            <option value="user" <?php if($user['role']=='user')echo'selected'; ?>>User</option>
            <option value="admin" <?php if($user['role']=='admin')echo'selected'; ?>>Admin</option>
        </select>
        <button class="w-full bg-indigo-600 py-3 rounded font-bold">บันทึก</button>
    </form>
</div>
</body></html>
