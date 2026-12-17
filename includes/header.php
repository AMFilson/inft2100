<?php
/**
 * A html header that is required by index.php in order to populate the header and nav bar
 *
 * PHP version 8.1.30
 *
 * @author  Andrew Filson Jr <andrew.filsonjr@dcmail.ca>
 * @version 1.0 (November 29, 2026)
 * @version 2.0 (December 14, 2026)
 */

// Start the session so every page can track if a user is logged in
session_start();

// ob start for redirects
ob_start();

require("./includes/functions.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>INFT2100 - <?php echo $title; ?></title>
    <!--
            Name: Andrew Filson Jr
            File: <?php echo $file . "\n"; ?>
            Date: <?php echo $date . "\n"; ?>
            Description: <?php echo $description . "\n"; ?>
        -->

    <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="css/styles.css" rel="stylesheet" />
</head>

<body>
    <!-- Responsive navbar-->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container px-5">
            <a class="navbar-brand" href="index.php"><?php echo $banner; ?></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <!-- Home Link -->
                    <li class="nav-item"><a class="nav-link<?php if ($file === 'index.php')
                        echo ' active'; ?>" href="index.php">Home</a></li>

                    <!-- Logged in links -->
                    <!-- This checks if the user is logged in and if they are, it shows the logged in links -->
                    <?php if (isset($_SESSION['user'])) { ?>
                        <li class="nav-item"><a class="nav-link<?php if ($file === 'grades.php')
                            echo ' active'; ?>" href="grades.php">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link<?php if ($file === 'logout.php')
                            echo ' active'; ?>" href="logout.php">Log out</a></li>
                        <?php
                    } else {
                        // This is for logged out users 
                        ?>
                        <!-- Logged out links -->
                        <li class="nav-item"><a class="nav-link<?php if ($file === 'login.php')
                            echo ' active'; ?>" href="login.php">Login</a></li>
                        <li class="nav-item"><a class="nav-link<?php if ($file === 'register.php')
                            echo ' active'; ?>" href="register.php">Register</a></li>
                        <?php
                    }
                    ?>
                </ul>
            </div>
        </div>
    </nav>
    <!-- The stuff in index.php should continue here
    copy pasted the div that seperates things in index.php -->
    <div class="container px-4 px-lg-5">