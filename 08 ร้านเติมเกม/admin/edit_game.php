<?php
require_once '../config/database.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') { header("Location: ../auth/login.php"); exit(); }
if (!isset($_GET['id'])) { header("Location: index.php"); exit(); }
$id = intval($_GET['id']);
$game = $conn->query("SELECT * FROM games WHERE id = $id")->fetch_assoc();
if (!$game) { header("Location: index.php"); exit(); }
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $image = trim($_POST['image']);
    $desc = trim($_POST['description']);
    $status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE games SET name=?, image=?, description=?, status=? WHERE id=?");
    $stmt->bind_param("ssssi", $name, $image, $desc, $status, $id);
    $stmt->execute();
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขเกม</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit&display=swap" rel="stylesheet">
    <style>body{font-family:'Kanit';}</style>
</head>
<body class="bg-gray-900 min-h-screen text-white">
<nav class="bg-gray-800 p-4"><a href="index.php" class="text-xl font-bold text-indigo-400">← Admin</a></nav>
<div class="max-w-lg mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">แก้ไขเกม</h1>
    <form method="POST" class="bg-gray-800 rounded-xl p-6">
        <label class="block mb-2">ชื่อเกม</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($game['name']); ?>" class="w-full bg-gray-700 rounded px-4 py-2 mb-4" required>
        <label class="block mb-2">URL รูปภาพ</label>
        <input type="text" name="image" value="<?php echo htmlspecialchars($game['image']); ?>" class="w-full bg-gray-700 rounded px-4 py-2 mb-4">
        <label class="block mb-2">รายละเอียด</label>
        <textarea name="description" class="w-full bg-gray-700 rounded px-4 py-2 mb-4"><?php echo htmlspecialchars($game['description']); ?></textarea>
        <label class="block mb-2">สถานะ</label>
        <select name="status" class="w-full bg-gray-700 rounded px-4 py-2 mb-4">
            <option value="active" <?php if($game['status']=='active')echo'selected'; ?>>Active</option>
            <option value="inactive" <?php if($game['status']=='inactive')echo'selected'; ?>>Inactive</option>
        </select>
        <button class="w-full bg-indigo-600 py-3 rounded font-bold">บันทึก</button>
    </form>
</div>
</body></html>
