<?php
/*
Name: Andrew Filson Jr
File: grades.php
Date: Nov 29th 2026
Updated: Dec 14th 2026
Course: Intermediate Web Dev
@author: Andrew Filson Jr
@version 1.3 (December 14, 2026)
Desc: A page that displays student records of the courses they've taken and their results
*/

// variables for title, file, desc, date and banner
$title = "Student Records";
$file = "grades.php";
$description = "displays student records of the courses they've taken and their results";
$date = "December 14th 2026";
$banner = "Student Grades Portal";

//connect to header
include("./includes/header.php");

// Only allow logged-in students to view this page
if (!isset($_SESSION['user'])) {
    $_SESSION['message'] = "You must be logged in to view your grades.";
    // redirect to login page, clear the buffer and exit the current script
    header("Location: ./login.php");
    ob_flush();
    exit();
}

// Grab any flash message passed from another page (like logout or grades) and displays it
$msg = isset($_SESSION['message']) ? $_SESSION['message'] : "";
// set the session message to an empty string to prevent it from being displayed again
$_SESSION['message'] = "";

$output = "";

// Validate the URL to see if an ID was provided, if not an error code is provided with an example of valid input
// multiple checks here to avoid crashes on invalid decimal input, text, etc.
if (!isset($_GET["id"]) || $_GET["id"] == "" || filter_var($_GET["id"], FILTER_VALIDATE_INT) === false) {
    // print the header
    $output .= "<h1>Student Grade Records</h1>";

    // check if we need to display any form of error msg based off user provided input
    if (isset($_GET["id"]) && $_GET["id"] != "" && !is_numeric($_GET["id"])) {
        $output .= "<h2>ERROR: Please enter numbers only (ex. 100662941)</h2>";
    } elseif (isset($_GET["id"]) && is_numeric($_GET["id"])) {
        $output .= "<h2>ERROR: Please enter only whole numbers, no decimals (ex. 100662941)</h2>";
    }

    // default image for student card 
    $output .= '<img src="./assets/default-grade.jpeg" alt="image of a blank student card, default image" width="900" height="400" />';
    // example guidance
    $output .= "<p>Please enter a valid numeric student ID in the URL or search bar below (ex. 100662941).</p>";
} else {
    // grab user id from url, its displayed on frontend as student id
    $student_id = $_GET["id"];

    // Pg execute sql statement for getting student records
    $student_result = pg_execute($conn, "get_student_info", array($student_id));
    // count the number of rows in the resultset
    $student_records = pg_num_rows($student_result);

    // If they cannot be found in the system at all
    if ($student_records == 0) {
        // adding dynamic images
        $output .= '<img src="./assets/error-grade.jpeg" alt="image of a student card that does not exist, error image" width="900" height="400" class="mt-4" />';
        $output .= "<h1>Student Academic Record</h1>";
        $output .= "<p>Student Not Found: No student record exists with ID " . htmlspecialchars($student_id) . ".</p>";
    } else {
        // A whole bunch of gets which run when I run the pg execute cmd above
        $id_value = pg_fetch_result($student_result, 0, "user_id");
        $first_name = pg_fetch_result($student_result, 0, "first_name");
        $last_name = pg_fetch_result($student_result, 0, "last_name");
        // get the first name and last name then insert into a variable containing full name for easy formatting in output
        $full_name = $first_name . " " . $last_name;
        $email = pg_fetch_result($student_result, 0, "email");
        $program_code = pg_fetch_result($student_result, 0, "program_code");
        $program_name = pg_fetch_result($student_result, 0, "program_name");
        // same trick as above, get program name and code and set a variable equal to them for easy formatting in output
        $program = $program_name . " (" . $program_code . ")";

        // Execute prepared statement to retrieve student grades first so we know which image to display
        $grades_result = pg_execute($conn, "get_student_grades", array($student_id));
        $records = pg_num_rows($grades_result);

        // Only show found-grade.jpeg at the top if the student actually has grades
        if ($records > 0) {
            $output .= '<img src="./assets/found-grade.jpeg" alt="student found image, a student card with example info" width="900" height="400" />';
        }

        $output .= "<h1>" . $full_name . "</h1>";
        $output .= "<p>Student ID: " . $id_value . "</p>";
        $output .= "<p>Program: " . $program . "</p>";
        $output .= "<p>Email Address: " . $email . "</p>";

        // For first semester students if they have yet to have any grades
        if ($records == 0) {
            $output .= '<img src="./assets/no-grades.jpeg" alt="image of a blank report card, in the shape of a student card" width="900" height="400" />';
            $output .= "<p>No grades available yet. Please try again after final exam grades have been provided.</p>";
        } else {
            // table header/title
            $output .= "<h2>Final Course Marks</h2>";
            // table itself
            $output .= '<table border="1" width="100%">';
            // table field names
            $output .= "<tr><th>Course Code</th><th>Course Name</th><th>Highest Grade</th><th>Date Achieved</th></tr>";

            // For loop derived from example provided in bond-movies.php
            for ($i = 0; $i < $records; $i++) {
                $output .= "\n\t<tr>\n\t\t<td>" . pg_fetch_result($grades_result, $i, "course_code") . "</td>";
                $output .= "\n\t\t<td>" . pg_fetch_result($grades_result, $i, "course_name") . "</td>";
                $output .= "\n\t\t<td>" . pg_fetch_result($grades_result, $i, "final_grades") . "%</td>";
                $output .= "\n\t\t<td>" . pg_fetch_result($grades_result, $i, "completion_date") . "</td>\n\t</tr>";
            }

            $output .= "</table>";
        }
    }
}

// A search bar to input a student id into created using a form method
// sits outside the if statement so I dont have to write this 3 times for no reason
$output .= '<form method="get" action="grades.php" class="my-4">';
$output .= '<label for="id">Enter Student ID:</label> ';
// For grabbing any input name="id" is what allows the getter in the php check $_GET["id"] to grab this value when the submit button is clicked
$output .= '<input type="text" id="id" name="id" placeholder="e.x. 100900033" required /> ';
$output .= '<button type="submit">Submit</button>';
$output .= '</form>';

// prints output to page
echo $output;

include("./includes/footer.php");
?>