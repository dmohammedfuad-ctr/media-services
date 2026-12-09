<?php
require_once __DIR__ . '/../src/bootstrap.php';

$auth  = new AuthController();
$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email  = trim($_POST['email'] ?? '');
    $result = $auth->login($email, $_POST['password'] ?? '');
    if ($result['success']) {
        header('Location: ' . AuthController::homeFor($result['role']));
        exit;
    }
    $error = $result['message'];
} elseif ($auth->isLoggedIn()) {
    header('Location: ' . AuthController::homeFor($_SESSION['role']));
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log In - Media Services</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="card">
    <h1>Media Services</h1>
    <h2>Log In</h2>

    <?php if ($error !== ''): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post" action="login.php">
        <label for="email">Email</label>
        <input type="text" id="email" name="email" value="<?= htmlspecialchars($email) ?>">

        <label for="password">Password</label>
        <input type="password" id="password" name="password">

        <button type="submit">Log In</button>
    </form>
</div>
</body>
</html>