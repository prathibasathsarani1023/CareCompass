<?php
$servername = "localhost";
$username = "root";  // Your MySQL username
$password = "";  // Your MySQL password
$dbname = "hospital_db";  // Database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get report ID from URL
$report_id = $_GET['id'];

// Get current report text
$sql = "SELECT report_text FROM reports WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $report_id);
$stmt->execute();
$stmt->store_result();
$stmt->bind_result($report_text);

if ($stmt->num_rows > 0) {
    $stmt->fetch();
} else {
    echo "Report not found!";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get updated report text
    $updated_report_text = $_POST['report_text'];

    if (empty($updated_report_text)) {
        echo "Report text cannot be empty!";
        exit();
    }

    // Update the report
    $update_sql = "UPDATE reports SET report_text = ? WHERE id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("si", $updated_report_text, $report_id);

    if ($update_stmt->execute()) {
        echo "Report updated successfully.";
    } else {
        echo "Error: " . $update_stmt->error;
    }

    $update_stmt->close();
}

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Report</title>
    <link rel="stylesheet" href="login.css" />
    <link rel="stylesheet" href="report_management.css">
</head>
<body>

    <h2>Update Report</h2>
    <form action="update_report.php?id=<?php echo $report_id; ?>" method="POST">
        <textarea name="report_text" required><?php echo htmlspecialchars($report_text); ?></textarea>
        <button type="submit">Update Report</button>
    </form>

</body>
</html>

<?php
$conn->close();
?>
