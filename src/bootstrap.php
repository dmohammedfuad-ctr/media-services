<?php
// bootstrap.php: starts the session and loads the classes. Every page includes this file first.
session_start();

require_once __DIR__ . '/Database/Database.php';
require_once __DIR__ . '/Entities/User.php';
require_once __DIR__ . '/Controllers/AuthController.php';