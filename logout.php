<?php
// logout.php
// This script logs out the user by destroying the session and redirecting to the login page.
session_start();
session_unset();
session_destroy();
header('Location: login.php');
exit();
