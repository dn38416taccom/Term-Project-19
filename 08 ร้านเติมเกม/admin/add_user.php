<?php
require_once '../config/database.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') { header("Location: ../auth/login.php"); exit(); }
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $balance = floatval($_POST['balance']);
    $role = $_POST['role'];
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, balance, role) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssds", $username, $email, $password, $balance, $role);
    $stmt->execute();
}
header("Location: index.php");
