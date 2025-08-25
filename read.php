<?php

declare(strict_types=1);

require_once 'Database.php';
require_once 'User.php';

$db = (new Database())->getConnection();
$user = new User($db);

$users = $user->getAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User List</title>
</head>
<body>
    <h2>User List</h2>
    <a href="create.php">➕ Add New User</a>
    <table border="1" cellpadding="10">
        <tr>
            <th>#</th>
            <th>👤 Name</th>
            <th>📧 Email</th>
            <th>⚙️ Actions</th>
        </tr>
        <?php if (!empty($users)): ?>
            <?php foreach ($users as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td>
                        <a href="update.php?id=<?= $row['id'] ?>">✏️ Edit</a>
                        |
                        <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this user?');">🗑️ Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4">No users found.</td></tr>
        <?php endif; ?>
    </table>
</body>
</html>
