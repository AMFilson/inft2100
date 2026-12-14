<?php
/*
Name: Andrew Filson Jr
File: logout.php
Date: Dec 14th 2026
Course: Intermediate Web Dev
Desc: Logs the current user out by clearing and destroying the session, then redirects to login.php
*/

// Variables for title, file, desc, date and banner (needed by header.php)
$title = "Logout";
$file = "logout.php";
$description = "Logs the student out of the student grades portal";
$date = "December 14th 2026";
$banner = "Student Grades Portal";

// Connect to the header (starts the existing session and turns on output buffering)
include("./includes/header.php");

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
?>