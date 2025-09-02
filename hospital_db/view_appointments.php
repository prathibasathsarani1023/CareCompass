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

// SQL query to retrieve all appointments
$sql = "SELECT id, name, email, date, time, branch, doctor FROM appointments";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Appointments</title>
    <link rel="stylesheet" href="login.css" />
    <link rel="stylesheet" href="feedback.css" />
    
</head>
<body>

    <h2>Appointments</h2>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Date</th>
            <th>Time</th>
            <th>Branch</th>
            <th>Doctor</th>
            <th>Action</th>
        </tr>

        <?php
        // Display each appointment
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . $row['id'] . "</td>
                        <td>" . $row['name'] . "</td>
                        <td>" . $row['email'] . "</td>
                        <td>" . $row['date'] . "</td>
                        <td>" . $row['time'] . "</td>
                        <td>" . $row['branch'] . "</td>
                        <td>" . $row['doctor'] . "</td>
                        <td><a href='delete_appointment.php?id=" . $row['id'] . "'>Delete</a></td>
                    </tr>";
            }
        } else {
            echo "<tr><td colspan='8'>No appointments found</td></tr>";
        }
        ?>

    </table>

</body>
</html>

<?php
// Close the connection
$conn->close();
?>
