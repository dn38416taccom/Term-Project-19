<?php
require_once '../config/database.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') { header("Location: ../auth/login.php"); exit(); }
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    if ($id != $_SESSION['user_id']) {
        $conn->query("DELETE FROM users WHERE id = $id");
    }
}
header("Location: index.php");
