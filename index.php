<?php
session_start();
require 'backend/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include 'header.php';
?>
<?php include 'sidebar.php'; ?>

<section class="section-1">
    <h1>WELCOME <?php echo $_SESSION['full_name']; ?></h1>
    <p><?php echo $_SESSION['role']; ?></p>
</section>

<?php include 'footer.php'; ?>