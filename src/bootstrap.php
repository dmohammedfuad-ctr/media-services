<?php
// bootstrap.php: starts the session and loads the classes. Every page includes this file first.
session_start();

require_once __DIR__ . '/Database/Database.php';

// Entity package
require_once __DIR__ . '/Entities/User.php';
require_once __DIR__ . '/Entities/ServiceType.php';
require_once __DIR__ . '/Entities/StatusUpdate.php';
require_once __DIR__ . '/Entities/ReferenceFile.php';
require_once __DIR__ . '/Entities/ServiceRequest.php';

// Control package
require_once __DIR__ . '/Controllers/AuthController.php';
require_once __DIR__ . '/Controllers/RequestController.php';