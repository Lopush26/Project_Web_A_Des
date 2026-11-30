<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/Auth.php';

$auth = new Auth();
$auth->logout();

setFlash('success', 'Anda telah berhasil keluar dari sistem.');
redirect(APP_URL . '/login.php');
