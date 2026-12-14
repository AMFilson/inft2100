<?php
/* // Name: Andrew Filson Jr
// File: index.php
// Date: Nov 29th 2026
// Course: Intermediate Web Dev
// Desc: A home page for a student grades portal
// */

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
                <div class="col-lg-7"><img class="img-fluid rounded mb-4 mb-lg-0" src="./assets/homepage.jpeg" alt="A picture of an open book with some writing utensils and a watch ontop" /></div>
                <div class="col-lg-5">
                    <h1 class="font-weight-light">Andrew's student grades portal</h1>
                    <p>This is a portal where users can come to view and search grades for students enrolled in computer programming at durham college</p>
                    <a class="btn btn-primary" href="grades.php">Check Your Grades</a>
                </div>
            </div>
            <!-- Call to Action-->
            <div class="card text-white bg-secondary my-5 py-4 text-center">
                <div class="card-body"><p class="text-white m-0">To check your grades you will need to go to the grades page and add "?id="STUDENTIDNUM" at the end of the url, then reload the page.</p></div>
            </div>
            <!-- Content Row-->
            <div class="row gx-4 gx-lg-5 mb-5">
                <div class="col-md-4 mb-5">
                    <div class="card h-100">
                        <div class="card-body">
                            <h2 class="card-title">Example Valid Student ID</h2>
                            <p class="card-text">Click the blue button below in order to test how the grades page works with an example valid student ID stored in the database.</p>
                        </div>
                        <div class="card-footer"><a class="btn btn-primary btn-sm" href="grades.php?id=100900000">Check it out!</a></div>
                    </div>
                </div>
                <div class="col-md-4 mb-5">
                    <div class="card h-100">
                        <div class="card-body">
                            <h2 class="card-title">Example Invalid Student ID</h2>
                            <p class="card-text">Click the blue button below in order to test how the grades page works with an example invalid student ID that is not in the database.</p>
                        </div>
                        <div class="card-footer"><a class="btn btn-primary btn-sm" href="grades.php?id=888">Check it out!</a></div>
                    </div>
                </div>
                <div class="col-md-4 mb-5">
                    <div class="card h-100">
                        <div class="card-body">
                            <h2 class="card-title">Example First Semester Student ID</h2>
                            <p class="card-text">Click the blue button below in order to test how the grades page works for a first-semester student who does not have any final grades recorded yet.</p>
                        </div>
                        <div class="card-footer"><a class="btn btn-primary btn-sm" href="grades.php?id=100900045">Check it out!</a></div>
                    </div>
                </div>
            </div>
<!-- Connect this page to the footer -->
<?php
include("./includes/footer.php");
?>