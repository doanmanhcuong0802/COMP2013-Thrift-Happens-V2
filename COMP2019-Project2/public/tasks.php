<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/TaskRepository.php';
require_once __DIR__ . '/../src/TaskForm.php';
require_once __DIR__ . '/../src/view.php';

if (!isset($_SESSION['account_id'])) {
    echo 'Please log in. <a href="login.php">Log in</a>';
    exit;
}

$accountId = (int) $_SESSION['account_id'];
$pdo = connect();
$taskRepository = new TaskRepository($pdo);

$message = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $form = new TaskForm(
            (string) ($_POST['title'] ?? ''),
            (string) ($_POST['priority'] ?? '')
        );

        if ($form->isValid()) {
            $taskRepository->add(
                $accountId,
                $form->getTitle(),
                $form->getPriority()
            );
            $message = 'Task added.';
        } else {
            $errors = $form->getErrors();
        }
    } elseif ($action === 'done') {
        $taskId = (int) ($_POST['id'] ?? 0);

        $message = $taskRepository->markDone($accountId, $taskId)
            ? 'Task marked as done.'
            : 'Task not found.';
    } elseif ($action === 'delete') {
        $taskId = (int) ($_POST['id'] ?? 0);

        $message = $taskRepository->remove($accountId, $taskId)
            ? 'Task deleted.'
            : 'Task not found.';
    }
}

$tasks = $taskRepository->findByAccount($accountId);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Tasks</title>
</head>
<body>

<h1>My Tasks</h1>

<?php if ($message !== ''): ?>
    <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<?php foreach ($errors as $error): ?>
    <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
<?php endforeach; ?>

<h2>Add a Task</h2>

<form method="post">
    <input type="hidden" name="action" value="add">

    <label for="title">Task title:</label>
    <input type="text" id="title" name="title">

    <label for="priority">Priority:</label>
    <select id="priority" name="priority">
        <option value="1">High</option>
        <option value="2">Medium</option>
        <option value="3">Low</option>
    </select>

    <button type="submit">Add Task</button>
</form>

<h2>Task List</h2>

<?php if (count($tasks) === 0): ?>
    <p>No tasks yet.</p>
<?php else: ?>
    <?php foreach ($tasks as $task): ?>
        <div>
            <p><?= getTaskLine($task) ?></p>

            <?php if ((int) $task['done'] === 0): ?>
                <form method="post">
                    <input type="hidden" name="action" value="done">
                    <input type="hidden" name="id" value="<?= (int) $task['id'] ?>">
                    <button type="submit">Done</button>
                </form>
            <?php endif; ?>

            <form method="post">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int) $task['id'] ?>">
                <button type="submit">Delete</button>
            </form>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<p><a href="report.php">View Report</a></p>
<p><a href="logout.php">Log Out</a></p>

</body>
</html>
