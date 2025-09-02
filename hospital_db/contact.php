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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phonenumber = $_POST['phonenumber'];
    $country = $_POST['country'];
    $subject = $_POST['subject'];

    // Basic validation: Check if all fields are filled
    if (empty($fullname) || empty($email) || empty($phonenumber) || empty($country) || empty($subject)) {
        echo "All fields are required!";
        exit();
    }

    // Sanitize input (Optional but recommended)
    $fullname = htmlspecialchars($fullname);
    $email = htmlspecialchars($email);
    $phonenumber = htmlspecialchars($phonenumber);
    $country = htmlspecialchars($country);
    $subject = htmlspecialchars($subject);

    // Validate phone number (ensure it's 10 digits)
    if (!preg_match("/^\d{10}$/", $phonenumber)) {
        echo "Phone number must be 10 digits.";
        exit();
    }

    // Prepare SQL query to insert contact data into the database
    $stmt = $conn->prepare("INSERT INTO contacts (fullname, email, phonenumber, country, subject) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $fullname, $email, $phonenumber, $country, $subject);

    // Execute the query
    if ($stmt->execute()) {
        echo "Thank you for contacting us. We will get back to you shortly!";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>
