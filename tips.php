<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sustainable Living Tips - EcoAware</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .checklist {
            list-style: none; /* Removing default bullets */
            padding-left: 0;
        }
        .checklist li {
            padding: 10px;
            margin-bottom: 10px;
            background-color: #e5f5e5;
            border-left: 5px solid #2b6a4a;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
        }
        .checklist li::before {
            content: "✅";
            margin-right: 15px;
            font-size: 1.2rem;
        }
        .checklist input[type='checkbox'] {
            margin-left: auto; /* Push checkbox to the end */
            transform: scale(1.5);
            cursor: pointer;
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
        <h2>Sustainable Living Tips</h2>
        <p>Adopt these simple lifestyle changes to reduce your environmental footprint. Use the checklist below to track your green habits.</p>

        <ul class="checklist">
            <li>Zero-waste grocery shopping (reusable bags only) <input type="checkbox"></li>
            <li>Turn off lights and electronics when not in use <input type="checkbox"></li>
            <li>Compost organic waste at home <input type="checkbox"></li>
            <li>Take shorter showers to save water <input type="checkbox"></li>
            <li>Use public transport or carpool <input type="checkbox"></li>
            <li>Fix leaky faucets to prevent water waste <input type="checkbox"></li>
            <li>Recycle paper, glass, plastic, and metal <input type="checkbox"></li>
            <li>Buy local produce to reduce carbon footprint <input type="checkbox"></li>
            <li>Replace incandescent bulbs with LED lights <input type="checkbox"></li>
            <li>Carry a reusable water bottle and coffee cup <input type="checkbox"></li>
        </ul>
    </div>

    <footer>
        <p>&copy; 2026 EcoAware Platform. All rights reserved.</p>
    </footer>
</body>
</html>
