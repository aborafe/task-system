<?php
session_start();
require 'backend/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$currentUserRole = $_SESSION['role'];
$currentUserId = $_SESSION['user_id'];
$msg = '';

// Fetch subordinates for assignment
$subordinates = [];
$stmt = $pdo->prepare("SELECT id, full_name, role FROM users WHERE manager_id = ? AND is_active = 1");
$stmt->execute([$currentUserId]);
$subordinates = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $details = $_POST['details'];
    $assignedTo = $_POST['assigned_to'];
    $dueAt = $_POST['due_at'];
    $visibility = $_POST['visibility'];

    if (empty($dueAt))
        $dueAt = null;

    // Validation: Assigned user must be self or direct subordinate
    $validAssignee = false;
    if ($assignedTo == $currentUserId) {
        $validAssignee = true;
    } else {
        foreach ($subordinates as $sub) {
            if ($sub['id'] == $assignedTo) {
                $validAssignee = true;
                break;
            }
        }
    }

    if (!$validAssignee) {
        $msg = "<p style='color:red;'>Invalid Assignee.</p>";
    } else {
        $sql = "INSERT INTO tasks (created_by, assigned_to, title, details, due_at, visibility, status) 
                VALUES (?, ?, ?, ?, ?, ?, 'PENDING')";

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$currentUserId, $assignedTo, $title, $details, $dueAt, $visibility]);
            $msg = "<p style='color:green;'>Task Created Successfully!</p>";
        } catch (PDOException $e) {
            $msg = "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
        }
    }
}
?>
<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<section class="section-1">
    <h1>Create New Task</h1>
    <?php echo $msg; ?>

    <form method="POST" class="form-container" style="max-width:600px; margin-top:20px;">
        <div class="form-group" style="margin-bottom:15px;">
            <label>Task Title</label>
            <input type="text" name="title" required style="width:100%; padding:8px;">
        </div>

        <div class="form-group" style="margin-bottom:15px;">
            <label>Details</label>
            <textarea name="details" required style="width:100%; padding:8px; height:100px;"></textarea>
        </div>

        <div class="form-group" style="margin-bottom:15px;">
            <label>Assign To</label>
            <select name="assigned_to" required style="width:100%; padding:8px;">
                <option value="<?php echo $currentUserId; ?>">Myself</option>
                <?php foreach ($subordinates as $sub): ?>
                    <option value="<?php echo $sub['id']; ?>">
                        <?php echo htmlspecialchars($sub['full_name']); ?> (<?php echo $sub['role']; ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group" style="margin-bottom:15px;">
            <label>Due Date</label>
            <input type="datetime-local" name="due_at" style="width:100%; padding:8px;">
        </div>

        <div class="form-group" style="margin-bottom:15px;">
            <label>Visibility</label>
            <select name="visibility" style="width:100%; padding:8px;">
                <option value="PRIVATE">Private (Assigned Only)</option>
                <option value="PUBLIC">Public (Everyone)</option>
            </select>
        </div>

        <button type="submit"
            style="padding:10px 20px; background:#00adb5; color:white; border:none; cursor:pointer;">Assign
            Task</button>
    </form>
</section>

<?php include 'footer.php'; ?>