<?php
/**
 * Login page that authenticates existing students using sessions, cookies, and bcrypt password verification
 *
 * PHP version 8.1.30
 *
 * @author  Andrew Filson Jr <andrew.filsonjr@dcmail.ca>
 * @version 1.0 (December 14, 2026)
 */

// Variables for title, file, desc, date and banner
$title = "Login";
$file = "login.php";
$description = "Login page for authenticating students into the student grades portal";
$date = "December 14th 2026";
$banner = "Student Grades Portal";

// Include the header on this page to start the session, output buffering, and load functions.php
include("./includes/header.php");

// Grab any flash message passed from another page (like logout or grades) and displays it
$msg = isset($_SESSION['message']) ? $_SESSION['message'] : "";
// set the session message to an empty string to prevent it from being displayed again
$_SESSION['message'] = "";



// define a variable to hold any login error messages
$error = "";

// Check if the LOGIN_COOKIE exists so we can pre-fill the student ID input
$student_id = isset($_COOKIE['LOGIN_COOKIE']) ? $_COOKIE['LOGIN_COOKIE'] : "";

// Check if the form was submitted in POST mode
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Grab and trim whitespace from the form inputs
    $student_id = trim($_POST['student_id']);
    $password = trim($_POST['password']);

    // Make sure both fields were filled in for student ID and password
    // filter_validate_int validates that the student_id is an integer before querying PostgreSQL
    if ($student_id === "" OR $password === "" OR filter_var($student_id, FILTER_VALIDATE_INT) === false) {
        $error = "Login failed, please enter in a valid Student ID and password or signup.";
        // Log the failed login attempt to logs/activity.log
        log_activity("Login Failed, using invalid Student ID format: " . $student_id);
    } else {
        // Execute the user_login prepared statement from functions.php
        // this will query the user table for the provided student ID
        $result = pg_execute($conn, "user_login", array($student_id));

        // If no matching student ID was found in the database
        if (pg_num_rows($result) === 0) {
            $error = "Login failed, please enter in a valid Student ID and password.";
            // Log the failed login attempt to logs/activity.log
            log_activity("Login Failed, using Student ID that does not exist: " . $student_id);
        } else {
            // Grab the user record as an associative array
            $user = pg_fetch_assoc($result);

            // Verify the plain-text password against the bcrypt hash stored in the database
            if (password_verify($password, $user['password'])) {
                // after confirming validity,
                // remove the password before storing the user info in the session
                unset($user['password']);

                // Store the user record with the OLD last_access timestamp in the session
                $_SESSION['user'] = $user;

                // Update last_access in the database to the current timestamp
                pg_execute($conn, "update_last_access", array($student_id));

                // Create a cookie which stores the value of the student id
                // so cookie basically knows which student is logged in for a set period of time
                // gets the current timestamp in seconds then,
                // multiplies it by 60sec * 60min * 24hrs * 30days to get 30 days in seconds
                setcookie("LOGIN_COOKIE", $student_id, time() + 60 * 60 * 24 * 30);
                // log a successful login attempt to the activity log
                log_activity("Login successful, using Student ID: " . $student_id . ", " . $user['first_name'] . " " . $user['last_name']);

                // Redirect to the grades dashboard after a successful login
                header("Location: ./grades.php");
                // flush output buffer
                ob_flush();
                // stop executing script
                exit();

            } else {
                // Password did not match the hash
                $error = "Login unsuccessful. Invalid Student ID or password.";
                log_activity("Login failed, using Student ID: " . $student_id . " Incorrect password provided");
            }
        }
    }
}
?>

<!-- login form that submits back to login.php in POST mode -->
<div class="row justify-content-center my-5">
    <div class="col-md-6">
        <!-- login page heading -->
        <h1 class="mb-4">Student Login</h1>

        <!-- PHP logic to display any session message (e.g. after logging out or being redirected) -->
        <?php
        if ($msg !== "") {
            echo '<div class="alert alert-info">' . htmlspecialchars($msg) . '</div>';
        }
        ?>

        <!-- PHP logic to display any login error messages -->
        <?php
        if ($error !== "") {
            echo '<div class="alert alert-danger">' . htmlspecialchars($error) . '</div>';
        }
        ?>

        <!-- Self-referring login form that submits back to login.php in POST mode -->
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
            <div class="mb-3">
                <!-- student id input, a label and input box for student id-->
                <label for="student_id" class="form-label">Student ID</label>
                <!--
                    value is set to php echo, which will echo out the value of $student_id based off user input
                    if student_id contains any funny chars which break the page then htmlspecialchars will
                    prevent that
                -->
                <input type="text" class="form-control" id="student_id" name="student_id"
                    value="<?php echo htmlspecialchars($student_id); ?>" placeholder="e.g. 100900000" required />
            </div>
            <div class="mb-3">
                <!-- password input, a label and password input box for default hidden characters -->
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required />
            </div>
            <!-- Submit button with the word "login" as content-->
            <button type="submit" class="btn btn-primary">Login</button>
        </form>
    </div>
</div>

<!-- Connect this page to the footer -->
<?php
include("./includes/footer.php");
