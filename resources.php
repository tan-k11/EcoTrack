<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resources - EcoAware</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .resource-card {
            background-color: white;
            padding: 1rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        .resource-card p {
            margin: 0;
            flex: 1;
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
        <h2>Downloadable Resources 📄</h2>
        <p>Access free PDFs and infographics to help you on your eco-friendly journey.</p>

        <div class="resource-card">
            <div>
                <h4>Zero-Waste Grocery List</h4>
                <p>A comprehensive guide to buying groceries without single-use plastics.</p>
            </div>
            <a href="#" class="btn btn-primary" download="Zero_Waste_List.pdf">Download PDF</a>
        </div>

        <div class="resource-card">
            <div>
                <h4>Home Energy Saving Guide</h4>
                <p>Step-by-step tips on how to reduce electricity usage and lower bills.</p>
            </div>
            <a href="#" class="btn btn-primary" download="Energy_Guide.pdf">Download PDF</a>
        </div>

        <div class="resource-card">
            <div>
                <h4>Global Warming Infographic</h4>
                <p>Visual presentation of how global warming impacts the climate.</p>
            </div>
            <a href="#" class="btn btn-secondary" download="Global_Warming.png">Download Image</a>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 EcoAware Platform. All rights reserved.</p>
    </footer>
</body>
</html>
