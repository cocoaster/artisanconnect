<?php
// session_guard.php
// This file manages session protection using session_start() to secure access to the pages.

session_start(); // Start the session

// Check if the user is logged in
if (!isset($_SESSION['user'])) {
    // If not logged in, redirect to the login page
    header('Location: login.php');
    exit(); // Ensure no further code is executed after the redirect
}
?>