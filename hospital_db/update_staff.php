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

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    // Fetch staff data from the database
    $sql = "SELECT id, name, email, phone, role, department FROM staff WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $staff = $result->fetch_assoc();

    // Check if staff member exists
    if (!$staff) {
        echo "Staff member not found!";
        exit();
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get updated form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $role = $_POST['role'];
    $department = $_POST['department'];

    // Validate if all fields are filled
    if (empty($name) || empty($email) || empty($phone) || empty($role) || empty($department)) {
        echo "All fields are required!";
        exit();
    }

    // Prepare SQL query to update staff data
    $stmt = $conn->prepare("UPDATE staff SET name = ?, email = ?, phone = ?, role = ?, department = ? WHERE id = ?");
    $stmt->bind_param("sssssi", $name, $email, $phone, $role, $department, $id);

    // Execute the query
    if ($stmt->execute()) {
        echo "Staff member updated successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Staff</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="staff style.css">
</head>
<body>

<h2>Update Staff Member</h2>

<form method="POST" action="">
    <label for="name">Name:</label>
    <input type="text" id="name" name="name" value="<?php echo $staff['name']; ?>" required><br><br>

    <label for="email">Email:</label>
    <input type="email" id="email" name="email" value="<?php echo $staff['email']; ?>" required><br><br>

    <label for="phone">Phone:</label>
    <input type="text" id="phone" name="phone" value="<?php echo $staff['phone']; ?>" required><br><br>

    <label for="role">Role:</label>
    <input type="text" id="role" name="role" value="<?php echo $staff['role']; ?>" required><br><br>

    <label for="department">Department:</label>
    <input type="text" id="department" name="department" value="<?php echo $staff['department']; ?>" required><br><br>

    <button type="submit">Update Staff</button>
</form>

</body>
</html>
