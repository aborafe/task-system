<?php
session_start();
require 'backend/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$currentUserId = $_SESSION['user_id'];

// Fetch Tasks
// We want to see if the assignee has read the task (if I created it).
// Join notifications where notification.user = task.assigned_to AND notification.task = task.id
$sql = "SELECT t.*, 
        creator.full_name as creator_name,
        assignee.full_name as assignee_name,
        n_me.is_read as my_read_status,
        n_assignee.is_read as assignee_read_status,
        n_assignee.read_at as assignee_read_time
        FROM tasks t
        JOIN users creator ON t.created_by = creator.id
        LEFT JOIN users assignee ON t.assigned_to = assignee.id
        LEFT JOIN notifications n_me ON t.id = n_me.task_id AND n_me.user_id = ? 
        LEFT JOIN notifications n_assignee ON t.id = n_assignee.task_id AND n_assignee.user_id = t.assigned_to
        WHERE t.assigned_to = ? OR t.created_by = ? OR t.visibility = 'PUBLIC'
        ORDER BY t.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$currentUserId, $currentUserId, $currentUserId]);
$tasks = $stmt->fetchAll();
?>
<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<section class="section-1">
    <h1>My Tasks</h1>

    <div style="width:100%; overflow-x:auto;">
        <table class="styled-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Assigned To</th>
                    <th>Created By</th>
                    <th>Status</th>
                    <th>Due Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $task): ?>
                    <tr onclick="window.location='task_details.php?id=<?php echo $task['id']; ?>'">
                        <td>
                            <?php
                            // Blue dot if I haven't read it (and I'm not the creator, usually creators read their own tasks implicitly but logic holds)
                            if (isset($task['my_read_status']) && $task['my_read_status'] == 0 && $task['assigned_to'] == $currentUserId): ?>
                                <span class="unread-indicator" title="New Task"></span>
                            <?php endif; ?>

                            <strong><?php echo htmlspecialchars($task['title']); ?></strong>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($task['assignee_name']); ?>

                            <!-- Read Receipt Logic: If I created it, and assigned to someone else -->
                            <?php if ($task['created_by'] == $currentUserId && $task['assigned_to'] != $currentUserId): ?>
                                <?php if ($task['assignee_read_status'] == 1): ?>
                                    <i class="fa fa-check-circle" aria-hidden="true" style="color:#00adb5; margin-left:5px;"
                                        title="Seen at <?php echo $task['assignee_read_time']; ?>"></i>
                                <?php else: ?>
                                    <i class="fa fa-check" aria-hidden="true" style="color:#ccc; margin-left:5px;"
                                        title="Delivered"></i>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($task['creator_name']); ?></td>
                        <td>
                            <span
                                class="status-badge <?php echo $task['status'] == 'COMPLETED' ? 'status-completed' : 'status-pending'; ?>">
                                <?php echo $task['status']; ?>
                            </span>
                        </td>
                        <td><?php echo $task['due_at'] ? date('M d', strtotime($task['due_at'])) : '-'; ?></td>
                        <td>
                            <a href="task_details.php?id=<?php echo $task['id']; ?>" class="btn btn-primary"
                                style="padding:5px 10px; font-size:12px;">View</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php if (empty($tasks)): ?>
            <p style="text-align:center; color:#666; margin-top:20px;">No tasks found.</p>
        <?php endif; ?>
    </div>
</section>

<?php include 'footer.php'; ?>