<?php
// Include DB logic to initialize if needed, but not strictly required to handle form on the same page.
include 'db.php';
$message_status = "";

// PHP Server-Side Validation
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $message = htmlspecialchars(trim($_POST['message']));

    if (empty($name) || empty($email) || empty($message)) {
        $message_status = "<p style='color:red;'>All fields are required! (PHP Validation)</p>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message_status = "<p style='color:red;'>Invalid email format! (PHP Validation)</p>";
    } else {
        // Save to DB
        $stmt = $conn->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);
        
        if ($stmt->execute()) {
            $message_status = "<p style='color:green; font-weight:bold;'>Thank you, $name! Your message has been sent successfully.</p>";
        } else {
            $message_status = "<p style='color:red;'>Error saving message.</p>";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - EcoAware</title>
    <link rel="stylesheet" href="css/styles.css">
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
        <h2>Contact / Join Us</h2>
        <p>Have questions, want to join our organization, or want to report an environmental issue? Let us know!</p>
        
        <!-- Status Message -->
        <?php echo $message_status; ?>

        <div style="background:white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-width: 600px; margin: auto;">
            <!-- Form with HTML5 Validation -->
            <form id="contactForm" method="POST" action="contact.php" onsubmit="return validateForm()">
                
                <div class="form-group">
                    <label for="name">Full Name: <span style="color:red">*</span></label>
                    <input type="text" id="name" name="name" required>
                    <small id="nameError" style="color:red; display:none;">Name must be at least 3 characters long.</small>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address: <span style="color:red">*</span></label>
                    <input type="email" id="email" name="email" required>
                    <small id="emailError" style="color:red; display:none;">Please enter a valid email address.</small>
                </div>
                
                <div class="form-group">
                    <label for="message">Message: <span style="color:red">*</span></label>
                    <textarea id="message" name="message" rows="5" required></textarea>
                    <small id="messageError" style="color:red; display:none;">Message cannot be empty.</small>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary" style="width:100%;">Send Message</button>
                </div>
            </form>
        </div>
    </div>

    <!-- JavaScript Validation -->
    <script>
        function validateForm() {
            let isValid = true;

            // Get Field Values
            let name = document.getElementById("name").value.trim();
            let email = document.getElementById("email").value.trim();
            let message = document.getElementById("message").value.trim();

            // Get Error Elements
            let nameError = document.getElementById("nameError");
            let emailError = document.getElementById("emailError");
            let messageError = document.getElementById("messageError");

            // Name Validation
            if (name.length < 3) {
                nameError.style.display = "block";
                isValid = false;
            } else {
                nameError.style.display = "none";
            }

            // Email Validation Loop
            let emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
            if (!emailPattern.test(email)) {
                emailError.style.display = "block";
                isValid = false;
            } else {
                emailError.style.display = "none";
            }

            // Message Validation
            if (message === "") {
                messageError.style.display = "block";
                isValid = false;
            } else {
                messageError.style.display = "none";
            }

            return isValid;
        }
    </script>

    <footer>
        <p>&copy; 2026 EcoAware Platform. All rights reserved.</p>
    </footer>
</body>
</html>
