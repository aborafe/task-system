<?php
require 'db.php';

$password = password_hash('123', PASSWORD_DEFAULT);

// We must disable FK checks because root_admin_id refers to self, which doesn't exist at INSERT time.
$pdo->exec("SET FOREIGN_KEY_CHECKS=0");

$sql = "INSERT INTO users (full_name, email, password_hash, role, is_active, root_admin_id) 
        VALUES ('System Admin', 'admin@gmail.com', '$password', 'ADMIN', 1, 0)";

try {
    $pdo->exec($sql);
    $adminId = $pdo->lastInsertId();

    // Update root_admin_id to be self
    $updateSql = "UPDATE users SET root_admin_id = ? WHERE id = ?";
    $stmt = $pdo->prepare($updateSql);
    $stmt->execute([$adminId, $adminId]);

    echo "Admin user created successfully.\n";
} catch (PDOException $e) {
    echo "Error creating admin: " . $e->getMessage() . "\n";
}

$pdo->exec("SET FOREIGN_KEY_CHECKS=1");
?>
