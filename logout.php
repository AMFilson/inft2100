<?php
/**
 * Logs the current user out by clearing and destroying the session, then redirects to login.php
 *
 * PHP version 8.1.30
 *
 * @author  Andrew Filson Jr <andrew.filsonjr@dcmail.ca>
 * @version 1.0 (December 14, 2026)
 */

// Variables for title, file, desc, date and banner (needed by header.php)
$title = "Logout";
$file = "logout.php";
$description = "Logs the student out of the student grades portal";
$date = "December 14th 2026";
$banner = "Student Grades Portal";

// Connect to the header (starts the existing session and turns on output buffering)
include("./includes/header.php");

// Log the logout event before clearing the session so we have full context of user logout history
if (isset($_SESSION['user'])) {
    log_activity("Logout successful, Student ID: " . $_SESSION['user']['user_id'] . ", " . $_SESSION['user']['first_name'] . " " . $_SESSION['user']['last_name']);
}

// Clear all variables stored in the current session
session_unset();

// Destroy the session on the server
session_destroy();

// Restart a fresh empty session just to carry the logout message over to login.php
session_start();

// Store the logout confirmation message on the new session
$_SESSION['message'] = "You have successfully logged out";

// Redirect the user back to the login page
header("Location: ./login.php");
ob_flush();
exit();
