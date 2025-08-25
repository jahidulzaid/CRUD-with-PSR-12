<?php

declare(strict_types=1);

require_once 'Database.php';
require_once 'User.php';

$db = (new Database())->getConnection();
$user = new User($db);

$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';

    if ($user->create($name, $email)) {
        $message = "User created successfully!";
    } else {
        $message = "Failed to create user.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create User</title>
</head>
<body>
    <h2>Create User</h2>
    <?php if ($message): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="post">
        <label>
            Name: <input type="text" name="name" required>
        </label><br><br>
        <label>
            Email: <input type="email" name="email" required>
        </label><br><br>
        <button type="submit">Save</button>
    </form>

    <p><a href="read.php">📋 View Users</a></p>
</body>
</html>
