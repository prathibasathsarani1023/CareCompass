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

// SQL query to retrieve all staff members
$sql = "SELECT id, name, email, phone, role, department FROM staff";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Management</title>
    <link rel="stylesheet" href="login.css" />
    <link rel="stylesheet" href="staff style.css">
</head>
<body>

    <h2>Staff Management</h2>
    <a href="add_staff.php">Add New Staff</a><br><br>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Role</th>
            <th>Department</th>
            <th>Actions</th>
        </tr>

        <?php
        // Display each staff member
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . $row['id'] . "</td>
                        <td>" . $row['name'] . "</td>
                        <td>" . $row['email'] . "</td>
                        <td>" . $row['phone'] . "</td>
                        <td>" . $row['role'] . "</td>
                        <td>" . $row['department'] . "</td>
                        <td>
                            <a href='update_staff.php?id=" . $row['id'] . "'>Update</a> | 
                            <a href='delete_staff.php?id=" . $row['id'] . "'>Delete</a>
                        </td>
                    </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No staff members found</td></tr>";
        }
        ?>

    </table>

</body>
</html>

<?php
// Close the connection
$conn->close();
?>
