<?php
session_start();
unset($_SESSION['auth']);
$base = dirname($_SERVER['SCRIPT_NAME'], 3);
header('Location: ' . $base . '/index.php');
exit;
