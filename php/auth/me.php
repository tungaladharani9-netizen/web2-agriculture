<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/db.php';
start_session();

if (!isset($_SESSION['user'])) json_out(['ok'=>false]);
json_out(['ok'=>true,'user'=>$_SESSION['user']]);




