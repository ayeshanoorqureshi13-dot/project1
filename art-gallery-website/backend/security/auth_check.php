<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: /art-gallery-website/frontend/login.php');
    exit();
}

// For admin pages
function requireAdmin() {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        header('HTTP/1.0 403 Forbidden');
        echo 'Access Denied';
        exit();
    }
}

// For regular user pages
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: /art-gallery-website/frontend/login.php');
        exit();
    }
}
?>