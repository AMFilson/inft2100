<?php
/**
 * Page used to register a new user into the student grades portal
 *
 * PHP version 8.1.30
 *
 * @author  Andrew Filson Jr <andrew.filsonjr@dcmail.ca>
 * @version 1.0 (December 15, 2026)
 */

// Variables for title, file, desc, date and banner
$title = "Register";
$file = "register.php";
$description = "Registration page for enrolling new students into the student grades portal";
$date = "December 15th 2026";
$banner = "Student Grades Portal";

// Connect to the header
include("./includes/header.php");

// Any users that are already logged in will see a message and then be redirected to grades page
// Nothing else in this php file wil run after
if (isset($_SESSION['user'])) {
    $_SESSION['message'] = "You are already logged in and cannot register a new account.";
    header("Location: ./grades.php");
    ob_flush();
    exit();
}

// Set up variables for all fields except the password and an array for errors
$email = "";
$first_name = "";
$last_name = "";
$birth_date = "";
$program_code = "";
$errors = array();

// rogram codes matching the programs table in the DB
$possible_programs = array("CPGA", "CPGM");

// Check if the form was submitted in POST mode
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Grab and trim whitespace from form inputs
    $email = isset($_POST['email']) ? trim($_POST['email']) : "";
    $first_name = isset($_POST['first_name']) ? trim($_POST['first_name']) : "";
    $last_name = isset($_POST['last_name']) ? trim($_POST['last_name']) : "";
    $password = isset($_POST['password']) ? trim($_POST['password']) : "";
    $confirm_password = isset($_POST['confirm_password']) ? trim($_POST['confirm_password']) : "";
    $birth_date = isset($_POST['birth_date']) ? trim($_POST['birth_date']) : "";
    $program_code = isset($_POST['program_code']) ? trim($_POST['program_code']) : "";

    // Validate email the max chars set top match database design in create users table
    if ($email === "") {
        // if no valid input display an error
        $errors[] = "Email address is required.";
        // if email address is invalid display an error
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address entered: " . $email;
        // remove the invalid input so they can try again
        $email = "";
        // if email address is too long display an error
    } elseif (strlen($email) > 100) {
        $errors[] = "Email address must be 100 characters or less. You entered: " . $email;
        // remove the invalid input so they can try again
        $email = "";
    }

    // Validate first name the max chars set top match database design in create users table
    if ($first_name === "") {
        // if first name is empty display an error
        $errors[] = "First name is required.";
    } elseif (strlen($first_name) > 50) {
        // over char limit, clear invalid input so they can try again
        $errors[] = "First name must be 50 characters or less. You entered: " . $first_name;
        $first_name = "";
    }

    // Validate last name the max chars set top match database design in create users table
    if ($last_name === "") {
        // if last name is empty display an error
        $errors[] = "Last name is required.";
    } elseif (strlen($last_name) > 50) {
        // over char limit, clear invalid input so they can try again
        $errors[] = "Last name must be 50 characters or less. You entered: " . $last_name;
        $last_name = "";
    }

    // Validate password must be within the defined char range
    if ($password === "") {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 8) {
        // over under char limit, clear invalid input so they can try again
        $errors[] = "Password is too short. It must be at least 8 characters long.";
        $password = "";
    } elseif (strlen($password) > 32) {
        // over char limit, clear invalid input so they can try again
        $errors[] = "Password is too long. It must be 32 characters or less.";
        $password = "";
    }

    // Validate confirm password must be the same as password
    if ($confirm_password === "") {
        $errors[] = "Please confirm your password.";
    } elseif ($password !== $confirm_password) {
        // no match clear and retry
        $errors[] = "Passwords do not match. Please try again.";
        $confirm_password = "";
    }

    // Validate birth date 
    if ($birth_date === "") {
        // if an empty field display error
        $errors[] = "Birth date is required.";
    } else {
        // split the birthdate into a string array with 3 elements divided by -
        $birthday_split = explode("-", $birth_date);
        // validate that each element contains a number and that the date is valid
        // This is so dumb, since HTML orders date in Y-M-D but checkdate() formats in M-D-Y 
        // I have to sort my splitcheck accordingly else it wont work
        if (count($birthday_split) !== 3 OR !checkdate((int) $birthday_split[1], (int) $birthday_split[2], (int) $birthday_split[0])) {
            $errors[] = "Invalid birth date entered: " . $birth_date;
            $birth_date = "";
            // if date is in the future display error and clear 
        } elseif ($birth_date > date("Y-m-d")) {
            $errors[] = "Birth date cannot be in the future. You entered: " . $birth_date;
            $birth_date = "";
        }
    }

    // Validate program radio button selection
    // switched all || to OR for better readability
    if ($program_code === "" OR !in_array($program_code, $possible_programs)) {
        $errors[] = "Please select a valid program (CPGA or CPGM).";
        $program_code = "";
    }

    // If all fields passed validation, hash password and insert into users then students
    if (count($errors) === 0) {
        // Hash the plain-text password using bcrypt before inserting
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        // Insert into users table using prepared statement from functions.php
        // user id is autogenerated here hence the field is omitted from the array
        $insert_user_result = @pg_execute(
            $conn,
            // call the insert_user prepared statement from functions.php to act using the db connection variable established above
            "insert_user",
            array($first_name, $last_name, $email, $birth_date, $hashed_password)
        );

        // if a user already exists, then the email has been already registered
        if (!$insert_user_result) {
            $errors[] = "Could not create an account the email " . $email . " is already in use.";
            $email = "";
        } else {
            // Grab the auto-generated user_id which is fetched and stored in new_user_id
            $new_user_id = pg_fetch_result($insert_user_result, 0, "user_id");

            // Insert the matching student record into the students table
            $insert_student_result = pg_execute(
                $conn,
                // call insert_student prepared statement from functions.php to act using the db connection variable established above
                "insert_student",
                array($new_user_id, $program_code)
            );

            // if it fails when trying to insert student record into db then display an error
            if (!$insert_student_result) {
                $errors[] = "User created, but there was a problem saving student program info.";
            } else {

                // Log the successful registration to logs/activity.log
                log_activity("Registration Successful, Student ID: " . $new_user_id . " " . $first_name . " " . $last_name . ", " . $email . " ");
                // Store success message with their new Student ID and redirect to login.php
                $_SESSION['message'] = "Registration successful! Your Student ID is " . $new_user_id . ". Please log in to access your account information.";
                header("Location: ./login.php");
                ob_flush();
                exit();
            }
        }
    }
}
?>

<!-- center the form container vertically and horizontally and display the heading -->
<div class="row justify-content-center my-5">
    <div class="col-md-6">
        <h1 class="mb-4">Student Registration</h1>

        <!-- a block of php code to display validation errors -->
        <?php
        // Display validation errors if any exist
        if (count($errors) > 0) {
            echo '<div class="alert alert-danger"><ul class="mb-0">';
            foreach ($errors as $single_error) {
                // Loop through errors array and display each error in a list item 
                echo '<li>' . htmlspecialchars($single_error) . '</li>';
            }
            echo '</ul></div>';
        }
        ?>

        <!-- HTML for the registration page-->
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <!-- value sticky so it doesnt clear upon submission -->
                <input type="text" class="form-control" id="email" name="email"
                    value="<?php echo htmlspecialchars($email); ?>" />
            </div>
            <div class="mb-3">
                <label for="first_name" class="form-label">First Name</label>
                <!-- value sticky so it doesnt clear upon submission -->
                <input type="text" class="form-control" id="first_name" name="first_name"
                    value="<?php echo htmlspecialchars($first_name); ?>" />
            </div>
            <div class="mb-3">
                <label for="last_name" class="form-label">Last Name</label>
                <!-- value sticky so it doesnt clear upon submission -->
                <input type="text" class="form-control" id="last_name" name="last_name"
                    value="<?php echo htmlspecialchars($last_name); ?>" />
            </div>
            <div class="mb-3">
                <!-- dont want to save password, so ensuring both this and confirm password have no value -->
                <label for="password" class="form-label">Password (8 to 32 characters)</label>
                <input type="password" class="form-control" id="password" name="password" />
            </div>
            <div class="mb-3">
                <!-- dont want to save password, so ensuring both this and confirm password have no value -->
                <label for="confirm_password" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" />
            </div>
            <div class="mb-3">
                <label for="birth_date" class="form-label">Birth Date</label>
                <!-- value sticky so it doesnt clear upon submission -->
                <input type="date" class="form-control" id="birth_date" name="birth_date"
                    value="<?php echo htmlspecialchars($birth_date); ?>" />
            </div>
            <div class="mb-3">
                <label class="form-label d-block">Program</label>
                <div class="form-check">
                    <!-- if cpga was selected, then it remains checked -->
                    <input class="form-check-input" type="radio" name="program_code" id="program_cpga" value="CPGA"
                        <?php if ($program_code === "CPGA")
                            echo "checked"; ?> />
                    <label class="form-check-label" for="program_cpga">CPGA - Computer Programming and Analysis</label>
                </div>
                <div class="form-check">
                    <!-- if cpgm was selected, then it remains checked -->
                    <input class="form-check-input" type="radio" name="program_code" id="program_cpgm" value="CPGM"
                        <?php if ($program_code === "CPGM")
                            echo "checked"; ?> />
                    <label class="form-check-label" for="program_cpgm">CPGM - Computer Programming</label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Register</button>
        </form>
    </div>
</div>

<!-- Connect this page to the footer -->
<?php
include("./includes/footer.php");
