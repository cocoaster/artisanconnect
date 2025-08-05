<?php
// index.php
// Redirects to dashboard if logged in, otherwise to login page.

session_start();
// If user is logged in, redirect to dashboard, else to login
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: dashboard.php');
    exit();
} else {
    header('Location: login.php');
    exit();
}
