<?php
require_once __DIR__ . '/../src/Database/Database.php';

try {
    $db = Database::getInstance();
    echo "Connected to the database.<br>";

    foreach ($db->query('SELECT name FROM service_types') as $row) {
        echo "Service type: " . htmlspecialchars($row['name']) . "<br>";
    }

    // Proof of the Singleton pattern: both variables hold the same object
    $same = (Database::getInstance() === $db) ? 'yes' : 'no';
    echo "Same object? " . $same;
} catch (Exception $e) {
    echo "Error: " . htmlspecialchars($e->getMessage());
}