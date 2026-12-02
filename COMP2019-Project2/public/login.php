<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/AccountRepository.php';

$accountRepository = new AccountRepository(connect());

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $id = $accountRepository->authenticate($email, $password);
if ($id !== null) {
    $_SESSION['account_id'] = $id;
    header('Location: tasks.php');
    exit;
} else {
     $message = 'Email or password is incorrect.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>

    <h1>Login</h1>

    <?php if ($message !== ''): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Email:</label>
        <input
            type="text"
            name="email"
            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
            required
        >

        <br><br>

        <label>Password:</label>
        <input
            type="password"
            name="password"
            required
        >

        <br><br>

        <button type="submit">Login</button>
    </form>

    <p>
        Don't have an account?
        <a href="register.php">Register here</a>
    </p>

</body>
</html>
