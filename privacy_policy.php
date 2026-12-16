<?php
/*
Name: Andrew Filson Jr
File: privacy_policy.php
Date: Dec 16th 2026
Course: Intermediate Web Dev
Desc: Privacy Policy page explaining what student data is collected and how it is protected

    Generation Note: The Privacy Policy text below was generated with AI assistance
    and tailored to Andrew's Student Grades Portal following Nolo's privacy policy guidelines:
    Legagneur, J. G. (n.d.). What to include in your website's privacy policy. Nolo.
    https://www.nolo.com/legal-encyclopedia/what-to-include-in-your-website-s-privacy-policy.html.
    Model used for AI generation was Gemini 4 Neon Medium thinking:
    Google. (2026). Gemini [Large language model]. https://gemini.google.com/
*/

// Variables for title, file, desc, date and banner
$title = "Privacy Policy";
$file = "privacy_policy.php";
$description = "Privacy Policy explaining how student information, cookies, and logs are handled on the portal";
$date = "December 16th 2026";
$banner = "Student Grades Portal";

// Connect to the header
include("./includes/header.php");
?>

<div class="my-5">
    <h1 class="mb-3">Privacy Policy</h1>
    <p class="text-muted">Last Updated: December 16, 2026</p>

    <h2 class="h4 mt-4">1. Information We Collect</h2>
    <p>When you register for and use Andrew's Student Grades Portal, we collect and store the following information:</p>
    <ul>
        <li><strong>Account and Identity Details:</strong> First name, last name, email address, birth date,
            auto-generated Student ID, and enrolled program code.</li>
        <li><strong>Authentication Data:</strong> Your password (stored strictly as a one-way bcrypt hash, never in
            plain text).</li>
        <li><strong>Academic Records:</strong> Course codes, course names, final marks, and completion dates associated
            with your Student ID.</li>
        <li><strong>Usage and Security Data:</strong> Account creation date, last access timestamp, and timestamped
            login, logout, and registration activity logs.</li>
    </ul>

    <h2 class="h4 mt-4">2. How We Use Your Information</h2>
    <p>Your information is used solely to operate this student portal, including:</p>
    <ul>
        <li>Creating and authenticating your student account.</li>
        <li>Displaying your personal profile and course grades on your private dashboard.</li>
        <li>Tracking login, logout, and failed authentication events to protect against unauthorized access.</li>
    </ul>

    <h2 class="h4 mt-4">3. Cookies and Sessions</h2>
    <p>
        This website uses PHP sessions to keep you signed in as you move between pages. When you
        successfully log in, the portal also sets a functional cookie named <code>LOGIN_COOKIE</code>
        that stores your Student ID for 30 days so the login form can pre-fill your ID on future visits.
        We do not use third-party advertising or tracking cookies.
    </p>

    <h2 class="h4 mt-4">4. Data Storage and Security</h2>
    <p>
        All student records are stored in a PostgreSQL database and accessed exclusively through
        parameterized prepared statements. Passwords are protected with bcrypt hashing via PHP's
        <code>password_hash()</code> and verified with <code>password_verify()</code>. We do not
        sell, rent, or share your personal information with third parties.
    </p>

    <h2 class="h4 mt-4">5. Policy Updates and Contact</h2>
    <p>
        This Privacy Policy may be updated as new portal features are added. Any updates will be
        posted on this page with a revised date. If you have questions about your data or account,
        please contact the portal administrator at <code>support@studentgradesportal.example</code>.
    </p>
</div>

<!-- Connect this page to the footer -->
<?php
include("./includes/footer.php");
?>