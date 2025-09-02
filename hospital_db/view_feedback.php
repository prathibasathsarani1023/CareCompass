<?php
// Database connection settings
$host = "localhost";
$username = "root"; // Use your database username
$password = "";     // Use your database password
$database = "hospital_db";

$conn = new mysqli($host, $username, $password, $database);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all feedback from the feedbacks table
$sql = "SELECT name, email, feedback, created_at FROM feedbacks ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="login.css" />
    <link rel="stylesheet" href="view_feedback.css">
    <style>
        #menuSearch {
            padding: 8px;
            margin: 10px 0;
            width: 200px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }
    </style>
    <script>
        function searchMenu() {
            let input = document.getElementById('menuSearch').value.toLowerCase();
            let links = document.querySelectorAll('.nav-links li');
            
            links.forEach(link => {
                let text = link.textContent.toLowerCase();
                if (text.includes(input)) {
                    link.style.display = "block";
                } else {
                    link.style.display = "none";
                }
            });
        }
    </script>
    
    <title>View Feedback | Care Compass Hospitals</title>
    
</head>
<body>
<header>
        <div class="container">
            <h1>Care Compass Hospitals</h1>
            <input type="text" id="menuSearch" onkeyup="searchMenu()" placeholder="Search menu...">
            <nav>
                <ul class="nav-links">
                    <li><a href="HTMLPage1.html">Home</a></li>
                    <li><a href="about.html">About</a></li>
                    <li><a href="services.html">Services</a></li>
                    <li><a href="doctor.html">Doctors</a></li>
                    <li><a href="view_feedback.php">Feedback</a></li>
                    <li><a href="HTMLPage4.html">Appointments</a></li>
                    <li><a href="contact.html">Contact</a></li>
                    <li><a href="login.html">Login</a></li>
                </ul>
            </nav>
        </div>
    </header>



    <!-- Feedback Display Section -->
    <section class="feedback-display-section">
        <h2>Recent Feedback</h2>
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<div class='feedback-item'>";
                echo "<h3>" . htmlspecialchars($row['name']) . " (" . htmlspecialchars($row['email']) . ")</h3>";
                echo "<p>" . nl2br(htmlspecialchars($row['feedback'])) . "</p>";
                echo "<small>Submitted on: " . $row['created_at'] . "</small>";
                echo "</div>";
            }
        } else {
            echo "<p>No feedback available.</p>";
        }
        ?>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2025 Care Compass Hospitals. All rights reserved.</p>
    </footer>
</div>
</body>
</html>

<?php
// Close the connection
$conn->close();
?>
