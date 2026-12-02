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

    try {
        $accountRepository->register($email, $password);

        $message = 'Account created. You can now log in.';
    } catch (InvalidArgumentException $exception) {
        $message = $exception->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
</head>
<body>

    <h1>Create Account</h1>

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

        <button type="submit">Register</button>
    </form>

    <p>
        Already have an account?
        <a href="login.php">Login here</a>
    </p>

</body>
</html>
