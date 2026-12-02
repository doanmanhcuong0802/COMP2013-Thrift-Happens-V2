<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/TaskRepository.php';

if (!isset($_SESSION['account_id'])) {
    echo 'Please log in. <a href="login.php">Log in</a>';
    exit;
}

$accountId = (int) $_SESSION['account_id'];

$pdo = connect();
$taskRepository = new TaskRepository($pdo);

$summary = $taskRepository->getSummary($accountId);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task Report</title>
</head>
<body>

<h1>Task Report</h1>

<?php if ($summary['total'] === 0): ?>

    <p>No tasks yet.</p>

<?php else: ?>

    <p>Total tasks: <?= $summary['total'] ?></p>
    <p>Done: <?= $summary['done'] ?></p>
    <p>Open: <?= $summary['open'] ?></p>

    <p>
        Open by priority:
        High <?= $summary['high'] ?>,
        Medium <?= $summary['medium'] ?>,
        Low <?= $summary['low'] ?>
    </p>

    <?php
    $complete = (int) round(
        $summary['done'] * 100 / $summary['total']
    );
    ?>

    <p>Complete: <?= $complete ?>%</p>

<?php endif; ?>

<p><a href="tasks.php">Back to Tasks</a></p>
<p><a href="logout.php">Log Out</a></p>

</body>
</html>
