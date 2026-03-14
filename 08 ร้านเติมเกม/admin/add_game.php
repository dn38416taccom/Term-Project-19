<?php
require_once '../config/database.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') { header("Location: ../auth/login.php"); exit(); }
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $image = trim($_POST['image']);
    $desc = trim($_POST['description']);
    if (!empty($name)) {
        $stmt = $conn->prepare("INSERT INTO games (name, image, description) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $image, $desc);
        $stmt->execute();
    }
}
header("Location: index.php");
