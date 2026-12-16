<?php
/** 
 * Acceptable Use Policy page for Student Grades Portal
 *
 * Generation Note: The Acceptable Use Policy text below was generated with AI assistance
 * and adapted for this fictional student grades portal using Durham College's
 * ADMIN-206 Acceptable Use of Information Technology policy as a structural reference:
 * Durham College. (2023, November). Acceptable use of information technology (Policy No. ADMIN-206).
 * https://www.durhamcollege.ca/wp-content/uploads/ADMIN-206-Acceptable-Use-of-IT.pdf
 * Model used for AI generation was Gemini 4 Neon Medium thinking:
 * Google. (2026). Gemini [Large language model]. https://gemini.google.com/
 *
 * PHP version 8.1.30
 *
 * @author  Andrew Filson Jr <andrew.filsonjr@dcmail.ca>
 * @version 1.0 (December 16, 2026)
 */

// Variables for title, file, desc, date and banner
$title = "Acceptable Use Policy";
$file = "aup.php";
$description = "Acceptable Use Policy outlining permitted and prohibited use of the student grades portal";
$date = "December 16th 2026";
$banner = "Student Grades Portal";

// Connect to the header
include("./includes/header.php");
?>



<div class="my-5">
    <h1 class="mb-3">Acceptable Use Policy (AUP)</h1>
    <p class="text-muted">Last Updated: December 16, 2026</p>

    <h2 class="h4 mt-4">1. Purpose</h2>
    <p>
        This Acceptable Use Policy outlines the rules for using Andrew's Student Grades Portal.
        The portal is provided to enrolled students for viewing their personal academic records
        and course marks in a secure environment. By registering for or logging into this portal,
        you agree to follow this policy.
    </p>

    <h2 class="h4 mt-4">2. Account Responsibility and Security</h2>
    <ul>
        <li>You are responsible for keeping your Student ID and password private.</li>
        <li>Do not share your login credentials with other students or third parties.</li>
        <li>Always use the <strong>Log out</strong> link when finished, especially on shared or lab computers.</li>
        <li>Provide accurate personal information (name, email address, birth date, and program) when registering.</li>
    </ul>

    <h2 class="h4 mt-4">3. Prohibited Activities</h2>
    <p>Users must not use this portal to:</p>
    <ul>
        <li>Attempt to access another student's account, session, or academic records.</li>
        <li>Bypass or tamper with authentication checks, cookies, forms, or database queries (such as SQL injection or
            cross-site scripting attempts).</li>
        <li>Create fake or duplicate accounts using someone else's email address or identity.</li>
        <li>Disrupt, overload, or interfere with the normal operation of the web server or underlying database.</li>
    </ul>

    <h2 class="h4 mt-4">4. Monitoring and Activity Logging</h2>
    <p>
        To protect student accounts and keep the portal secure, system activity including
        registrations, successful logins, failed login attempts, and logouts is recorded with
        timestamps in server activity logs. Users should have no expectation of anonymity when
        accessing authenticated areas of this portal.
    </p>

    <h2 class="h4 mt-4">5. Enforcement</h2>
    <p>
        Violations of this Acceptable Use Policy may result in temporary or permanent suspension
        of portal access, removal of offending accounts, and further academic or administrative
        review where applicable.
    </p>
</div>

<!-- Connect this page to the footer -->
<?php
include("./includes/footer.php");
