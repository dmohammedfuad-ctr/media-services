<?php
require_once __DIR__ . '/../src/bootstrap.php';

$auth = new AuthController();
$auth->logout();
header('Location: login.php');
exit;