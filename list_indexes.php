<?php
$pdo = new PDO('sqlite:' . __DIR__ . '/database/database.sqlite');
echo "\n--- INDEXES ---\n";
$stmt2 = $pdo->query("SELECT name, sql FROM sqlite_master WHERE type='index' AND sql IS NOT NULL");
foreach ($stmt2 as $row) {
    echo $row['sql'] . "\n";
}
