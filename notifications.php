<?php
session_start();
require 'backend/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$currentUserId = $_SESSION['user_id'];

// Fetch Notifications
$sql = "SELECT n.*, t.title as task_title 
        FROM notifications n
        JOIN tasks t ON n.task_id = t.id
        WHERE n.user_id = ? 
        ORDER BY n.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$currentUserId]);
$notifications = $stmt->fetchAll();

// Mark as read on click
if (isset($_GET['read_id'])) {
    $readId = $_GET['read_id'];
    $taskId = $_GET['task_id'];

    $upd = $pdo->prepare("UPDATE notifications SET is_read = 1, read_at = NOW() WHERE id = ? AND user_id = ?");
    $upd->execute([$readId, $currentUserId]);

    // Redirect to task details (not implemented yet, but for now stays here or goes to tasks list)
    header("Location: tasks.php");
    exit;
}
?>
<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<section class="section-1">
    <h1>Notifications</h1>
    <ul style="list-style:none; padding:0;">
        <?php foreach ($notifications as $notif): ?>
            <li
                style="background:<?php echo $notif['is_read'] ? '#f9f9f9' : '#e3f2fd'; ?>; border-bottom:1px solid #ddd; padding:15px; margin-bottom:5px;">
                <a href="?read_id=<?php echo $notif['id']; ?>&task_id=<?php echo $notif['task_id']; ?>"
                    style="text-decoration:none; color:#333; display:block;">
                    <strong>New Task Assigned:</strong> <?php echo htmlspecialchars($notif['task_title']); ?>
                    <br>
                    <small style="color:#666;"><?php echo $notif['created_at']; ?></small>
                    <?php if (!$notif['is_read']): ?>
                        <span
                            style="background:red; color:white; padding:2px 6px; border-radius:10px; font-size:10px;">NEW</span>
                    <?php endif; ?>
                </a>
            </li>
        <?php endforeach; ?>
        <?php if (empty($notifications)): ?>
            <p>No new notifications.</p>
        <?php endif; ?>
    </ul>
</section>

<?php include 'footer.php'; ?>