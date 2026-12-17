<?php
/**
 * A page that displays student records of the courses they've taken and their results
 *
 * PHP version 8.1.30
 *
 * @author  Andrew Filson Jr <andrew.filsonjr@dcmail.ca>
 * @version 1.0 (November 29, 2026)
 * @version 2.0 (December 14, 2026)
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
    $_SESSION['message'] = "You must be logged in to access your grades.";
    // redirect to login page, clear the buffer and exit the current script before rest of this code can run
    header("Location: ./login.php");
    ob_flush();
    exit();
}

// Grab any session flash message (e.g. if redirected here while already logged in) and clear it
$msg = isset($_SESSION['message']) ? $_SESSION['message'] : "";
$_SESSION['message'] = "";

$output = "";

// Display a session message at the top, if there is one
if ($msg !== "") {
    $output .= '<div class="alert alert-info mt-4">' . htmlspecialchars($msg) . '</div>';
}

// Pull the logged-in student's personal info from the session
// saved during login BEFORE last_access was updated
// password is not included in the session for security reasons
$student_id = $_SESSION['user']['user_id'];
$first_name = $_SESSION['user']['first_name'];
$last_name = $_SESSION['user']['last_name'];

// get the first name and last name then insert into a variable containing full name for easy formatting in output
$full_name = $first_name . " " . $last_name;
// The session should already have access to their email, enrol date, last access, program etc, just pulling it once more
// but not querying for it. This is done so that when the session is destroyed upon logout
// The user will need to log in once more to retrieve their information
$email = $_SESSION['user']['email'];
$enrol_date = $_SESSION['user']['created_at'];
$last_access = !empty($_SESSION['user']['last_access']) ? $_SESSION['user']['last_access'] : "First time logging in";
$program_code = $_SESSION['user']['program_code'];
$program_name = $_SESSION['user']['program_name'];
// same trick as above, get program name and code and set a variable equal to them for easy formatting in output
$program = $program_name . " (" . $program_code . ")";

// Execute prepared statement to retrieve student grades first so we know which image to display
$grades_result = pg_execute($conn, "get_student_grades", array($student_id));
// get number of classes they have grades for
$records = pg_num_rows($grades_result);

// Only show the found grade image if the student actually has grades
if ($records > 0) {
    $output .= '<img src="./assets/found-grade.jpeg" alt="student found image, a student card with example info" width="900" height="400" class="mt-4" />';
}
//  basic output of the students personal info and login history
// added htmlspecialchar on any input variables that the user could manipulate to potentially
// break the page
$output .= "<h1>" . htmlspecialchars($full_name) . "</h1>";
$output .= "<p>Student ID: " . $student_id . "</p>";
$output .= "<p>Program: " . $program . "</p>";
$output .= "<p>Email Address: " . htmlspecialchars($email) . "</p>";
$output .= "<p>Enrolment Date: " . $enrol_date . "</p>";
$output .= "<p>Last Access: " . $last_access . "</p>";

// For first semester students if they have yet to have any grades
if ($records === 0) {
    $output .= '<img src="./assets/no-grades.jpeg" alt="image of a blank report card, in the shape of a student card" width="900" height="400" />';
    $output .= "<p>No grades available yet. Please try again after final exam grades have been provided.</p>";
} else {
    // table header/title
    $output .= "<h2>Final Course Marks</h2>";
    // table itself
    $output .= '<table class="table table-striped table-bordered">';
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

// Display the output
echo $output;
include("./includes/footer.php");
