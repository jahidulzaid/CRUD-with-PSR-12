<?php

declare(strict_types=1);

require_once 'Database.php';
require_once 'User.php';

$db   = (new Database())->getConnection();
$user = new User($db);

$id      = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$current = $user->getById($id);

if (!$current) {
    die("User not found");
}

$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';

    if ($user->update($id, $name, $email)) {
        $message   = "User updated successfully!";
        $current   = $user->getById($id); // refresh data
    } else {
        $message = "Failed to update user.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
</head>
<body>
    <h2>Edit User</h2>
    <?php if ($message): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="post">
        <label>
            Name: <input type="text" name="name" value="<?= htmlspecialchars($current['name']) ?>" required>
        </label><br><br>
        <label>
            Email: <input type="email" name="email" value="<?= htmlspecialchars($current['email']) ?>" required>
        </label><br><br>
        <button type="submit">Update</button>
    </form>

    <p><a href="read.php">Back to User List</a></p>
</body>
</html>
