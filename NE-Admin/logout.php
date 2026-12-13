<?php

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/Functions/Auth.php";

$auth = new Auth();

// Destroy current authentication
$auth->logout();

// Redirect to login
header("Location: ./");
exit;

?>