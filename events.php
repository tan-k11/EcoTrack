<?php
// PHP Script to handle form submission
include 'db.php';
$event_status = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $event_name = htmlspecialchars($_POST['event_name']);
    $event_date = $_POST['event_date'];
    $location = htmlspecialchars($_POST['location']);
    $description = htmlspecialchars($_POST['description']);

    // Perform Insert Operation
    $stmt = $conn->prepare("INSERT INTO events (event_name, event_date, location, description) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $event_name, $event_date, $location, $description);

    if ($stmt->execute()) {
        $event_status = "<p style='color:green; font-weight:bold;'>Event successfully submitted!</p>";
    } else {
        $event_status = "<p style='color:red;'>Error submitting event.</p>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join or Organise Events - EcoAware</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .event-card {
            background-color: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="logo">EcoAware 🌿</div>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="issues.php">Issues</a></li>
                <li><a href="initiatives.php">Initiatives</a></li>
                <li><a href="tips.php">Tips</a></li>
                <li><a href="aqi.php">AQI Tracker</a></li>
                <li><a href="events.php">Events</a></li>
                <li><a href="resources.php">Resources</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="donate.php" class="btn-donate">Donate</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h2>Join or Organise Events & Protests</h2>
        <p>Browse upcoming environmental events or submit your own protest / cleanup drive below.</p>

        <!-- Status Message -->
        <?php echo $event_status; ?>

        <!-- Event Form Section -->
        <div style="background:white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-bottom: 2rem;">
            <h3>Submit a New Event</h3>
            <form id="eventForm" method="POST" action="events.php">
                <div class="form-group">
                    <label for="event_name">Event Name:</label>
                    <input type="text" id="event_name" name="event_name" required>
                </div>
                <div class="form-group">
                    <label for="event_date">Date:</label>
                    <input type="date" id="event_date" name="event_date" required>
                </div>
                <div class="form-group">
                    <label for="location">Location:</label>
                    <input type="text" id="location" name="location" required>
                </div>
                <div class="form-group">
                    <label for="description">Detailed Description:</label>
                    <textarea id="description" name="description" rows="4" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Submit Event</button>
            </form>
        </div>

        <!-- Upcoming Events Section (Fetching from MySQL) -->
        <h3>Upcoming Community Events</h3>
        <p>The following events are fetched dynamically from the database using PHP and SQL "SELECT" operation.</p>
        
        <?php
        // Fetch operations from MySQL Database
        $sql = "SELECT * FROM events ORDER BY event_date ASC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            echo '<div class="grid-container">';
            while($row = $result->fetch_assoc()) {
                echo "<div class='event-card'>";
                echo "<h4>{$row['event_name']}</h4>";
                echo "<p><strong>Date:</strong> {$row['event_date']}</p>";
                echo "<p><strong>Location:</strong> {$row['location']}</p>";
                echo "<p>{$row['description']}</p>";
                echo "</div>";
            }
            echo '</div>';
        } else {
            echo "<p>No upcoming events found. Be the first to organise one!</p>";
        }
        $conn->close();
        ?>
    </div>

    <footer>
        <p>&copy; 2026 EcoAware Platform. All rights reserved.</p>
    </footer>
</body>
</html>
