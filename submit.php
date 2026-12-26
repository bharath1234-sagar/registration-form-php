<?php
// Redirect back to form if accessed directly without POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

// Helper to safely sanitize output
function clean($value) {
    return htmlspecialchars(trim((string)$value), ENT_QUOTES, 'UTF-8');
}

date_default_timezone_set("Asia/Kolkata");

$fullname      = clean($_POST["fullname"] ?? "");
$email         = clean($_POST["email"] ?? "");
$phone         = clean($_POST["phone"] ?? "");
$dob           = clean($_POST["dob"] ?? "");
$gender        = clean($_POST["gender"] ?? "");
$nationality   = clean($_POST["nationality"] ?? "");
$course        = clean($_POST["course"] ?? "");
$qualification = clean($_POST["qualification"] ?? "");
$percentage    = clean($_POST["percentage"] ?? "");
$college       = clean($_POST["college"] ?? "");
$address       = clean($_POST["address"] ?? "");
$statement     = clean($_POST["statement"] ?? "");
$skills        = isset($_POST["skills"]) && is_array($_POST["skills"])
                 ? array_map('clean', $_POST["skills"])
                 : [];

// Basic server-side validation
$missing = [];
if ($fullname === "") $missing[] = "Full Name";
if ($email === "") $missing[] = "Email Address";
if ($phone === "") $missing[] = "Mobile Number";
if ($course === "") $missing[] = "Course";

$refId = "APP-" . date("Ymd") . "-" . strtoupper(substr(md5(uniqid((string)mt_rand(), true)), 0, 6));
$submittedAt = date("d M Y, h:i A") . " IST";
$formattedDob = $dob ? date("d M Y", strtotime($dob)) : "-";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Submitted | <?php echo $refId; ?></title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
    <nav class="navbar no-print">
        <div class="nav-container">
            <div class="logo">EduPortal<span>.Reg</span></div>
            <button id="themeToggle" class="theme-btn" type="button">Dark Mode</button>
        </div>
    </nav>

    <main class="main-wrapper">
        <div class="card">
            <?php if (!empty($missing)): ?>
                <div class="form-header">
                    <div class="badge" style="background: var(--danger-soft); color: var(--danger);">Submission Incomplete</div>
                    <h1>Missing Required Fields</h1>
                    <p class="subtitle">Please go back and fill in: <?php echo implode(", ", $missing); ?></p>
                </div>
                <div class="form-actions" style="justify-content: center;">
                    <a href="index.html" class="btn btn-primary">&larr; Back to Registration Form</a>
                </div>
            <?php else: ?>
                <div class="form-header">
                    <div class="badge badge-success">&#10003; Registration Successful</div>
                    <h1>Application Confirmation Receipt</h1>
                    <p class="subtitle">Your online application has been received and formatted below.</p>
                </div>

                <div class="receipt-meta">
                    <div><strong>Application ID:</strong> <?php echo $refId; ?></div>
                    <div><strong>Submitted On:</strong> <?php echo $submittedAt; ?></div>
                    <div><strong>Status:</strong> Confirmed</div>
                </div>

                <h2 class="section-title">Applicant Details</h2>
                <table class="summary-table">
                    <tbody>
                        <tr><th>Full Name</th><td><strong><?php echo $fullname; ?></strong></td></tr>
                        <tr><th>Email Address</th><td><?php echo $email; ?></td></tr>
                        <tr><th>Mobile Number</th><td>+91 <?php echo $phone; ?></td></tr>
                        <tr><th>Date of Birth</th><td><?php echo $formattedDob; ?></td></tr>
                        <tr><th>Gender</th><td><?php echo $gender ?: "-"; ?></td></tr>
                        <tr><th>Nationality</th><td><?php echo $nationality ?: "-"; ?></td></tr>
                        <tr><th>Permanent Address</th><td><?php echo nl2br($address); ?></td></tr>
                    </tbody>
                </table>

                <h2 class="section-title">Academic &amp; Program Details</h2>
                <table class="summary-table">
                    <tbody>
                        <tr><th>Program Applied For</th><td><strong><?php echo $course; ?></strong></td></tr>
                        <tr><th>Highest Qualification</th><td><?php echo $qualification; ?></td></tr>
                        <tr><th>Percentage / CGPA</th><td><strong><?php echo $percentage; ?></strong></td></tr>
                        <tr><th>Previous School / College</th><td><?php echo $college; ?></td></tr>
                        <tr>
                            <th>Technical Interests</th>
                            <td>
                                <?php if (!empty($skills)): ?>
                                    <div class="pill-list">
                                        <?php foreach ($skills as $skill): ?>
                                            <span><?php echo $skill; ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <em>None selected</em>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php if ($statement !== ""): ?>
                            <tr><th>Statement of Purpose</th><td><?php echo nl2br($statement); ?></td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>

                <div class="form-actions no-print">
                    <button type="button" class="btn btn-primary" onclick="window.print()">Print / Save as PDF</button>
                    <a href="index.html" class="btn btn-outline">Submit Another Application</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer class="footer no-print">
        <p>&copy; 2026 Online Registration Portal &bull; Built with HTML5, CSS3, JavaScript, jQuery &amp; PHP</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>
