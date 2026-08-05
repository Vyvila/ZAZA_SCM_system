<?php
$pdo = new PDO('sqlite:' . __DIR__ . '/database/database.sqlite');
$stmt = $pdo->query("SELECT name, sql FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
foreach ($stmt as $row) {
    echo "====================================\n";
    echo "TABLE: " . $row['name'] . "\n";
    echo $row['sql'] . "\n\n";
}
