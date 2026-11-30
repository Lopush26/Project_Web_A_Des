<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/../src/Database.php';

// Instance database koneksi global / helper
function getDb(): PDO
{
    return Database::getInstance()->getConnection();
}
