<?php
require_once __DIR__ . '/../src/bootstrap.php';

$auth = new AuthController();
if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit;
}
if (!$auth->hasRole('Client')) {
    header('Location: ' . AuthController::homeFor($_SESSION['role']));
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Client Home - Media Services</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="card">
    <h1>Welcome, <?= htmlspecialchars($_SESSION['full_name']) ?></h1>
    <p>You are logged in as <strong>Client</strong>.</p>
    <p><a href="request_new.php">Submit a new service request</a></p>
    <p><a href="logout.php">Log out</a></p>
</div>
</body>
</html>