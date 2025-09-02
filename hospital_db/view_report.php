<?php
// Start the session to maintain user info
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hospital_db";  // Adjust the database name as necessary

$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variable to hold report details
$report = null;
$error = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    // Fetch user_id based on the email entered
    $query = "SELECT id FROM users WHERE email = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // If the email exists, fetch the user_id
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $user_id = $user['id'];

        // Now fetch the reports associated with this user_id
        $query = "SELECT id, report_text, report_date FROM reports WHERE user_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        // If reports are found, store them
        if ($result->num_rows > 0) {
            $report = $result->fetch_assoc(); // Fetch the first report
        } else {
            $error = "No reports found for this email.";
        }
    } else {
        $error = "No user found with this email.";
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Patient Report</title>
    <link rel="stylesheet" href="login.css" />
    <link rel="stylesheet" href="report-style.css">
</head>
<body>

<header>
    <h1>Care Compass Hospitals</h1>
</header>

<section>
    <h2>View Your Patient Report</h2>
    <form action="view_report.php" method="POST">
        <label for="email">Enter Your Email</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" required>
        <button type="submit">View Report</button>
    </form>

    <?php if ($report): ?>
        <h3>Report Details</h3>
        <p><strong>Report ID:</strong> <?php echo htmlspecialchars($report['id']); ?></p>
        <p><strong>Report Text:</strong> <?php echo nl2br(htmlspecialchars($report['report_text'])); ?></p>
        <p><strong>Date:</strong> <?php echo $report['report_date']; ?></p>
    <?php elseif (isset($error)): ?>
        <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>
</section>

</body>
</html>
