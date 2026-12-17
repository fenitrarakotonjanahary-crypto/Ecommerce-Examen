<?php
$base = __DIR__ . '/../data/shop.db';
if (file_exists($base)) {
    unlink($base);
}
$pdo = new PDO('sqlite:' . $base);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));
echo "Base créée : data/shop.db\n";
