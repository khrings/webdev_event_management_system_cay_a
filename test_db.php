<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3307', 'ralphproj_user', 'ralphproj_password');
    echo 'Connection successful' . PHP_EOL;
    
    // Try to create the database
    $pdo->exec('CREATE DATABASE IF NOT EXISTS test');
    echo 'Database created/verified' . PHP_EOL;
} catch (Exception $e) {
    echo 'Connection failed: ' . $e->getMessage() . PHP_EOL;
    exit(1);
}
