<?php
session_start();
require 'backend/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$currentUserRole = $_SESSION['role'];
$currentUserId = $_SESSION['user_id'];

// Access Control
if ($currentUserRole === 'USER') {
    die("Access Denied");
}

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Determine Role to create
    $newRole = '';
    $managerId = null;

    if ($currentUserRole === 'ADMIN') {
        $newRole = 'LEADER';
        $managerId = $currentUserId; // Admin is the manager
    } elseif ($currentUserRole === 'LEADER') {
        $newRole = 'USER';
        $managerId = $currentUserId; // Leader is the manager
    }

    if ($newRole) {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (full_name, email, password_hash, role, manager_id, is_active) 
                VALUES (?, ?, ?, ?, ?, 1)";

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$fullName, $email, $passwordHash, $newRole, $managerId]);
            $msg = "<p style='color:green;'>User ($newRole) created successfully!</p>";
        } catch (PDOException $e) {
            $msg = "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
        }
    }
}
?>
<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<section class="section-1">
    <h1>Create New User</h1>
    <p>You are creating a new <strong><?php echo ($currentUserRole == 'ADMIN') ? 'LEADER' : 'USER'; ?></strong></p>

    <?php echo $msg; ?>

    <form method="POST" class="form-container" style="max-width:500px; margin-top:20px;">
        <div class="form-group" style="margin-bottom:15px;">
            <label>Full Name</label>
            <input type="text" name="full_name" required style="width:100%; padding:8px;">
        </div>
        <div class="form-group" style="margin-bottom:15px;">
            <label>Email</label>
            <input type="email" name="email" required style="width:100%; padding:8px;">
        </div>
        <div class="form-group" style="margin-bottom:15px;">
            <label>Password</label>
            <input type="password" name="password" required style="width:100%; padding:8px;">
        </div>
        <button type="submit"
            style="padding:10px 20px; background:#00adb5; color:white; border:none; cursor:pointer;">Create
            User</button>
    </form>
</section>

<?php include 'footer.php'; ?>