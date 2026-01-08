<?php
// File: project_uas/auth/logout.php

session_start();

// Hapus semua data session
$_SESSION = array();

// Hapus cookie session jika ada
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Hancurkan session
session_destroy();

// OPTION 1: Redirect ke login.php di folder yang sama (auth/)
header('Location: login.php');
exit();

// OPTION 2: Jika ingin dengan base URL
// $base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'] . "/project_uas/";
// header('Location: ' . $base_url . 'auth/login.php');

// OPTION 3: Jika file logout.php ada di root (project_uas/logout.php)
// header('Location: auth/login.php');
?>