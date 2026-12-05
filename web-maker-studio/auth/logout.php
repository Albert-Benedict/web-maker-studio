<?php
require_once __DIR__ . '/../config/db.php';

$_SESSION = [];
session_destroy();
header('Location: /web-maker-studio/index.php');
exit;