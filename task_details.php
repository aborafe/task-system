<?php
session_start();
require 'backend/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$currentUserId = $_SESSION['user_id'];
$taskId = $_GET['id'] ?? 0;

if (!$taskId) {
    die("Task ID required");
}

// Mark as Read Logic
// We update the notification for this task and user to is_read=1
$upd = $pdo->prepare("UPDATE notifications SET is_read = 1, read_at = NOW() WHERE task_id = ? AND user_id = ?");
$upd->execute([$taskId, $currentUserId]);

// Fetch Task Details
$sql = "SELECT t.*, 
        creator.full_name as creator_name,
        assignee.full_name as assignee_name
        FROM tasks t
        JOIN users creator ON t.created_by = creator.id
        LEFT JOIN users assignee ON t.assigned_to = assignee.id
        WHERE t.id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$taskId]);
$task = $stmt->fetch();

if (!$task) {
    die("Task not found or access denied.");
}

// Logic to check access rights could go here (e.g. is user related to task?)

// Handle Status Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    // Check if user is allowed to update (Assignee or Creator)
    if ($currentUserId == $task['assigned_to'] || $currentUserId == $task['created_by']) {
        try {
            $newStatus = $task['status'] === 'PENDING' ? 'COMPLETED' : 'PENDING';
            $updSt = $pdo->prepare("UPDATE tasks SET status = ? WHERE id = ?");
            $updSt->execute([$newStatus, $taskId]);
            // Refresh page
            header("Location: task_details.php?id=$taskId");
            exit;
        } catch (PDOException $e) {
            // Check for trigger error
            if ($e->getCode() == '45000') {
                $error = "Task Locked: The due date has passed.";
            } else {
                $error = "Error updating task: " . $e->getMessage();
            }
        }
    }
}
?>
<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<section class="section-1">
    <div style="width:100%; max-width:800px; padding:20px;">
        <a href="tasks.php" class="btn btn-warning" style="margin-bottom:20px;">&larr; Back to Tasks</a>

        <div style="background:white; padding:30px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1);">
            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                <div>
                    <h1 style="color:#333; margin-bottom:10px; border:none;">
                        <?php echo htmlspecialchars($task['title']); ?>
                    </h1>
                    <p style="color:#666; font-size:14px;">
                        Created by <strong><?php echo htmlspecialchars($task['creator_name']); ?></strong>
                        on <?php echo date('M d, Y H:i', strtotime($task['created_at'])); ?>
                    </p>
                </div>
                <span
                    class="status-badge <?php echo $task['status'] == 'COMPLETED' ? 'status-completed' : 'status-pending'; ?>"
                    style="font-size:14px; padding:8px 15px;">
                    <?php echo $task['status']; ?>
                </span>
            </div>

            <hr style="border:0; border-top:1px solid #eee; margin:20px 0;">

            <div style="margin-bottom:20px;">
                <h3 style="color:#00adb5; margin-bottom:10px;">Details</h3>
                <p style="ine-height:1.6; color:#444;"><?php echo nl2br(htmlspecialchars($task['details'])); ?></p>
            </div>

            <div
                style="display:flex; gap:20px; color:#555; font-size:14px; background:#f9f9f9; padding:15px; border-radius:5px;">
                <div><strong>Assigned To:</strong> <?php echo htmlspecialchars($task['assignee_name']); ?></div>
                <div><strong>Due Date:</strong>
                    <?php echo $task['due_at'] ? date('M d, Y H:i', strtotime($task['due_at'])) : 'No Due Date'; ?>
                </div>
                <div><strong>Visibility:</strong> <?php echo $task['visibility']; ?></div>
            </div>

            <div style="margin-top:30px; text-align:right;">
                <?php if ($currentUserId == $task['assigned_to'] || $currentUserId == $task['created_by']): ?>
                    <?php if ($task['status'] === 'PENDING'): ?>
                        <button onclick="toggleTaskStatus(<?php echo $task['id']; ?>, this)" class="btn btn-success">Mark as
                            Completed</button>
                    <?php else: ?>
                        <button onclick="toggleTaskStatus(<?php echo $task['id']; ?>, this)" class="btn btn-warning">Reopen
                            Task</button>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>