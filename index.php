<?php
/**
 * A home page for a student grades portal
 *
 * PHP version 8.1.30
 *
 * @author  Andrew Filson Jr <andrew.filsonjr@dcmail.ca>
 * @version 1.0 (November 29, 2026)
 * @version 2.0 (December 16, 2026)
 */

// variables for title, file banner, desc, date and banner

$title = "Landing";
$file = "index.php";
$description = "A home page for a student grades portal";
$date = "November 29th 2026";
$banner = "Student Grades Portal";

// connect to the header
include("./includes/header.php");

?>
<!-- Heading Row-->
<div class="row gx-4 gx-lg-5 align-items-center my-5">
    <div class="col-lg-7"><img class="img-fluid rounded mb-4 mb-lg-0" src="./assets/homepage.jpeg"
            alt="A picture of an open book with some writing utensils and a watch ontop" /></div>
    <div class="col-lg-5">
        <h1 class="font-weight-light">Andrew's student grades portal</h1>
        <p>This is a portal where users can come to view and search grades for students enrolled in computer programming
            at durham college</p>
        <a class="btn btn-primary" href="grades.php">Check Your Grades</a>
    </div>
</div>
<!-- Call to Action-->
<div class="card text-white bg-secondary my-5 py-4 text-center">
    <div class="card-body">
        <p class="text-white m-0">To check your grades you will need to go to login and view your info or use the
            dashboard button in the nav bar.</p>
    </div>
</div>
<!-- Content Row-->
<div class="row gx-4 gx-lg-5 mb-5">
    <div class="col-md-4 mb-5">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="card-title">Student Login</h2>
                <p class="card-text">Already enrolled? Sign in with your Student ID and password to access your private
                    academic dashboard and course marks.</p>
            </div>
            <div class="card-footer"><a class="btn btn-primary btn-sm" href="login.php">Login</a></div>
        </div>
    </div>
    <div class="col-md-4 mb-5">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="card-title">New Student Registration</h2>
                <p class="card-text">First time here? Create a student account, select your program, and receive your
                    Student ID to get started.</p>
            </div>
            <div class="card-footer"><a class="btn btn-primary btn-sm" href="register.php">Register</a></div>
        </div>
    </div>
    <div class="col-md-4 mb-5">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="card-title">Academic Dashboard</h2>
                <p class="card-text">View your student profile, enrolment date, last access time, and highest achieved
                    marks across all completed courses.</p>
            </div>
            <div class="card-footer"><a class="btn btn-primary btn-sm" href="grades.php">View Dashboard</a></div>
        </div>
    </div>
</div>
<!-- Connect this page to the footer -->
<?php
include("./includes/footer.php");
