<?php
// config.php: settings of the application.
// XAMPP default: MySQL user "root" with an empty password.
// In this computer MySQL runs on port 3307 (see the top of phpMyAdmin).
return [
    'db_host'       => 'localhost',
    'db_port'       => 3307,
    'db_name'       => 'media_services',
    'db_user'       => 'root',
    'db_pass'       => '',
    'max_file_size' => 20 * 1024 * 1024,   // 20 MB
    'allowed_types' => ['jpg', 'jpeg', 'png', 'pdf', 'docx', 'zip', 'mp4'],
];