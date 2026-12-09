<?php
// setup_users.php: creates the sample users used in the test cases (run once).
require_once __DIR__ . '/../src/Database/Database.php';

$db = Database::getInstance();
$password = 'Test@1234';

// full_name, email, role, is_active, company, phone, service_type_id, max_open_tasks, department
$users = [
    ['Demo Client',     'client1@mediaservices.test',     'Client',     1, 'Demo Cafe',   '0590000001', null, null, null],
    ['Demo Specialist', 'specialist1@mediaservices.test', 'Specialist', 1, null,          null,         2,    5,    null],
    ['Demo Manager',    'manager1@mediaservices.test',    'Manager',    1, null,          null,         null, null, 'Operations'],
    ['Inactive Client', 'inactive1@mediaservices.test',   'Client',     0, 'Old Company', null,         null, null, null],
];

foreach ($users as $u) {
    $exists = $db->query('SELECT user_id FROM users WHERE email = ?', [$u[1]]);
    if ($exists) {
        echo "Already exists: " . htmlspecialchars($u[1]) . "<br>";
        continue;
    }
    $db->execute(
        'INSERT INTO users (full_name, email, password_hash, role, is_active, company_name, phone, service_type_id, max_open_tasks, department)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
        [$u[0], $u[1], password_hash($password, PASSWORD_DEFAULT), $u[2], $u[3], $u[4], $u[5], $u[6], $u[7], $u[8]]
    );
    echo "Created: " . htmlspecialchars($u[1]) . "<br>";
}