<?php
/* // Name: Andrew Filson Jr
// File: functions.php
// Date: Nov 29th 2026
// Course: Intermediate Web Dev
// Desc: Contains the functions for connecting to the database and getting any relevant student records via sql statements
// */


// Connect to database using a function named db_connect
function db_connect(){
    $conn = pg_connect("host=127.0.0.1 dbname=adupokua_db user=adupokua password=shinigami28" );
    return $conn;
}

// Anytime $conn is used call the db connect function
$conn = db_connect();

// Query for getting all the student info to be displayed in grades page
pg_prepare(
    $conn,
    "get_student_info",
    "SELECT users.user_id, users.first_name, users.last_name, users.email, students.program_code, programs.program_name
     FROM users
     INNER JOIN students ON users.user_id = students.student_id
     LEFT JOIN programs ON students.program_code = programs.program_code
     WHERE users.user_id = $1"
);

// Query for getting the grades of the students including their final marks
pg_prepare(
    $conn,
    "get_student_grades",
    "SELECT marks.course_code, courses.course_name, MAX(marks.final_mark) AS "Final Grades", MAX(marks.achieved_at) AS "Completion Date"
     FROM marks
     INNER JOIN courses ON marks.course_code = courses.course_code
     WHERE marks.student_id = $1
     GROUP BY marks.course_code, courses.course_name
     ORDER BY marks.course_code ASC"
);

?>