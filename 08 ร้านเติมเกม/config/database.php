<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'project-02-01');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conn->query($sql) === FALSE) {
    die("Error creating database: " . $conn->error);
}

// Select database
$conn->select_db(DB_NAME);

// Create users table (8 fields)
$sql = "CREATE TABLE IF NOT EXISTS `users` (
    `id` INT(11) AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `phone` VARCHAR(20) DEFAULT NULL,
    `role` ENUM('user', 'admin') DEFAULT 'user',
    `balance` DECIMAL(10,2) DEFAULT 0.00,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$conn->query($sql);

// Create games table (6 fields)
$sql = "CREATE TABLE IF NOT EXISTS `games` (
    `id` INT(11) AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `image` VARCHAR(255) DEFAULT NULL,
    `description` TEXT DEFAULT NULL,
    `status` ENUM('active', 'inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$conn->query($sql);

// Create transactions table (8 fields)
$sql = "CREATE TABLE IF NOT EXISTS `transactions` (
    `id` INT(11) AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT(11) NOT NULL,
    `game_id` INT(11) NOT NULL,
    `package_name` VARCHAR(100) NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `player_id` VARCHAR(100) NOT NULL,
    `status` ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`game_id`) REFERENCES `games`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$conn->query($sql);

// Create deposits table for top-up money (7 fields)
$sql = "CREATE TABLE IF NOT EXISTS `deposits` (
    `id` INT(11) AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT(11) NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `slip_image` VARCHAR(255) DEFAULT NULL,
    `status` ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    `admin_note` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$conn->query($sql);

// Create packages table for game packages (7 fields)
$sql = "CREATE TABLE IF NOT EXISTS `packages` (
    `id` INT(11) AUTO_INCREMENT PRIMARY KEY,
    `game_id` INT(11) NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `price` DECIMAL(10,2) NOT NULL,
    `status` ENUM('active', 'inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`game_id`) REFERENCES `games`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$conn->query($sql);

// Insert default packages if not exists
$check = $conn->query("SELECT * FROM packages");
if ($check->num_rows == 0) {
    $games_list = $conn->query("SELECT id FROM games");
    while ($g = $games_list->fetch_assoc()) {
        $game_id = $g['id'];
        $default_packages = [
            ['แพ็คเกจ S - 50 เพชร', '50 เพชร/ไอเทม', 35],
            ['แพ็คเกจ M - 150 เพชร', '150 เพชร/ไอเทม', 99],
            ['แพ็คเกจ L - 300 เพชร', '300 เพชร/ไอเทม', 199],
            ['แพ็คเกจ XL - 600 เพชร', '600 เพชร/ไอเทม', 399],
            ['แพ็คเกจ XXL - 1200 เพชร', '1200 เพชร/ไอเทม', 799],
            ['แพ็คเกจ MAX - 2500 เพชร', '2500 เพชร/ไอเทม', 1599],
        ];
        foreach ($default_packages as $pkg) {
            $stmt = $conn->prepare("INSERT INTO packages (game_id, name, description, price) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("issd", $game_id, $pkg[0], $pkg[1], $pkg[2]);
            $stmt->execute();
        }
    }
}

// Insert default admin if not exists
$check = $conn->query("SELECT * FROM users WHERE username = 'admin'");
if ($check->num_rows == 0) {
    $admin_pass = password_hash('admin123', PASSWORD_DEFAULT);
    $conn->query("INSERT INTO users (username, password, email, role, balance) VALUES ('admin', '$admin_pass', 'admin@gamestore.com', 'admin', 0)");
}

// Insert sample games if not exists
$check = $conn->query("SELECT * FROM games");
if ($check->num_rows == 0) {
    $games = [
        ['Free Fire', 'https://i.imgur.com/wFxqGYJ.png', 'เติมเพชร Free Fire ราคาถูก'],
        ['PUBG Mobile', 'https://i.imgur.com/8eCjKQc.png', 'เติม UC PUBG Mobile ราคาพิเศษ'],
        ['Mobile Legends', 'https://i.imgur.com/JvQwVKp.png', 'เติมเพชร Mobile Legends'],
        ['Genshin Impact', 'https://i.imgur.com/6qKZ1Hp.png', 'เติม Genesis Crystal'],
        ['ROV', 'https://i.imgur.com/Y8qN3Bw.png', 'เติมคูปอง ROV']
    ];
    foreach ($games as $game) {
        $stmt = $conn->prepare("INSERT INTO games (name, image, description) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $game[0], $game[1], $game[2]);
        $stmt->execute();
    }
}

// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
