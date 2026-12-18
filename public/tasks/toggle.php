<?php
/**
 * Quick complete / reopen a task without opening the edit form.
 * POST-only, ownership-checked, keeps the current dashboard filters.
 */
require '../../includes/auth.php';
require '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id']) || !verifyCsrfToken($_POST['csrf_token'] ?? null)) {
    setToast('Invalid request.', 'error');
    redirect('../index.php');
}

$id      = filter_var($_POST['id'], FILTER_VALIDATE_INT);
$userId  = $_SESSION['user_id'];
$backTo  = '../index.php';

if (!$id) {
    setToast('Invalid task.', 'error');
    redirect($backTo);
}

try {
    $stmt = $conn->prepare('SELECT status FROM tasks WHERE id = :id AND user_id = :user_id');
    $stmt->execute([':id' => $id, ':user_id' => $userId]);
    $task = $stmt->fetch();

    if (!$task) {
        setToast('Task not found.', 'error');
        redirect($backTo);
    }

    $next = $task['status'] === 'completed' ? 'pending' : 'completed';
    $conn->prepare('UPDATE tasks SET status = :status WHERE id = :id AND user_id = :user_id')
         ->execute([':status' => $next, ':id' => $id, ':user_id' => $userId]);

    setToast($next === 'completed' ? 'Task completed!' : 'Task reopened.', 'success');
} catch (PDOException $e) {
    error_log('Toggle task error: ' . $e->getMessage());
    setToast('Could not update the task.', 'error');
}

redirect($backTo);
