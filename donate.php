<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donate to our Cause - EcoAware</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .donate-card {
            background-color: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 600px;
            margin: auto;
        }
        .progress-bar {
            width: 100%;
            background-color: #ddd;
            border-radius: 8px;
            overflow: hidden;
            margin: 1.5rem 0;
            height: 25px;
        }
        .progress {
            background-color: #4caf50;
            width: 60%;
            height: 100%;
            color: white;
            line-height: 25px;
            font-weight: bold;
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
        <div class="donate-card">
            <h2>Support the EcoAware Mission 💚</h2>
            <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=600&q=80" alt="Planting tree" style="width:100%; border-radius:8px; margin-top: 1rem;">
            
            <p>Your contribution directly funds community cleanup drives, tree planting initiatives, and renewable energy education programs across the country.</p>
            
            <div class="progress-bar">
                <div class="progress">$6,000 raised of $10,000 goal</div>
            </div>

            <p style="font-size: 1.2rem; font-weight:bold;">120 Donations</p>
            
            <!-- External link to donation platform -->
            <a href="https://www.gofundme.com" target="_blank" class="btn btn-primary" style="font-size:1.2rem; display:block; margin-top:1rem;">Donate Now</a>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 EcoAware Platform. All rights reserved.</p>
    </footer>
</body>
</html>
