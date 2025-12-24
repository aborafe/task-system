<?php
session_start();
require 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$currentUserId = $_SESSION['user_id'];
$input = json_decode(file_get_contents('php://input'), true);

if (isset($input['action']) && $input['action'] === 'update_status') {
    $taskId = $input['task_id'];

    // Fetch Task to verify permission
    $stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ?");
    $stmt->execute([$taskId]);
    $task = $stmt->fetch();

    if (!$task) {
        echo json_encode(['success' => false, 'error' => 'Task not found']);
        exit;
    }

    if ($currentUserId != $task['assigned_to'] && $currentUserId != $task['created_by']) {
        echo json_encode(['success' => false, 'error' => 'Permission denied']);
        exit;
    }

    try {
        $newStatus = $task['status'] === 'PENDING' ? 'COMPLETED' : 'PENDING';
        $upd = $pdo->prepare("UPDATE tasks SET status = ? WHERE id = ?");
        $upd->execute([$newStatus, $taskId]);

        echo json_encode(['success' => true, 'new_status' => $newStatus]);
    } catch (PDOException $e) {
        if ($e->getCode() == '45000') {
            echo json_encode(['success' => false, 'error' => 'Task Locked: Due date has passed']);
        } else {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }
    exit;
}

echo json_encode(['success' => false, 'error' => 'Invalid Request']);
