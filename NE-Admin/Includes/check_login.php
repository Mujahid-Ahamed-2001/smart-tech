<?php

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../Functions/Auth.php";

// Change this to your actual admin logout URL
$logoutUrl = "/smart-tech/NE-Admin/logout.php";

$auth = new Auth();

$loginResult = $auth->checkLogin();

if ($loginResult === false) {

    // Invalid, missing or expired authentication
    header("Location: " . $logoutUrl);
    exit;

}

// Make authenticated user ID available everywhere
$currentUserId = $loginResult['user_id'];

?>