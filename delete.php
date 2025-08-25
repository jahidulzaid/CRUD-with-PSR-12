<?php

declare(strict_types=1);

require_once 'Database.php';
require_once 'User.php';

$db   = (new Database())->getConnection();
$user = new User($db);

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    if ($user->delete($id)) {
        header("Location: read.php?msg=deleted");
        exit;
    } else {
        die("Error deleting user.");
    }
} else {
    die("Invalid user ID.");
}
