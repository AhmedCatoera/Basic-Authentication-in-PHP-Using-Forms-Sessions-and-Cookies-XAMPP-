<?php
session_start();

// destroy session
$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();

// remove cookie with name
setcookie('name', '', time() - 3600, '/');

header('Location: form.php');
exit();
