<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Environmental Issues - EcoAware</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        /* Example of Internal CSS */
        .issue-section {
            display: flex;
            align-items: center;
            margin-bottom: 2rem;
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .issue-section img {
            width: 300px;
            height: auto;
            border-radius: 8px;
            margin-right: 1.5rem;
        }
        .issue-text h3 {
            color: #d9534f;
        }
        /* Mobile responsive adjustments */
        @media screen and (max-width: 768px) {
            .issue-section {
                flex-direction: column;
            }
            .issue-section img {
                width: 100%;
                margin-right: 0;
                margin-bottom: 1rem;
            }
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
        <h2 style="text-align:center;">Major Environmental Issues</h2>
        <p style="text-align:center; margin-bottom: 2rem;">Understanding the core problems facing our planet today.</p>

        <!-- Climate Change -->
        <div class="issue-section">
            <img src="https://images.unsplash.com/photo-1549487922-383bc1c277bd?auto=format&fit=crop&w=600&q=80" alt="Climate Change">
            <div class="issue-text">
                <h3>🌍 Climate Change</h3>
                <p>Global temperatures are rising due to greenhouse gas emissions. This leads to melting ice caps, extreme weather events, and rising sea levels which threaten coastal communities.</p>
            </div>
        </div>

        <!-- Pollution -->
        <div class="issue-section">
            <img src="https://images.unsplash.com/photo-1611273426858-450d8e3c9fce?auto=format&fit=crop&w=600&q=80" alt="Pollution">
            <div class="issue-text">
                <h3>🏭 Pollution</h3>
                <p>Air, water, and soil pollution are major concerns. Plastic waste in oceans harms marine life, while industrial emissions pollute the air we breathe, presenting severe health risks.</p>
            </div>
        </div>

        <!-- Deforestation -->
        <div class="issue-section">
            <img src="https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?auto=format&fit=crop&w=600&q=80" alt="Deforestation">
            <div class="issue-text">
                <h3>🪓 Deforestation</h3>
                <p>Forests act as the lungs of the earth. However, widespread logging and clearing for agriculture destroy habitats, reduce biodiversity, and accelerate climate change.</p>
            </div>
        </div>

        <!-- HTML5 Video Embedding -->
        <h3 style="text-align:center; margin-top:2rem;">Educational Video</h3>
        <p style="text-align:center;">Watch this short video to learn more about environmental conservation.</p>
        <div style="text-align:center; margin-top:1rem;">
            <video width="80%" controls style="border-radius: 8px;">
                <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4">
                Your browser does not support HTML video.
            </video>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 EcoAware Platform. All rights reserved.</p>
    </footer>
</body>
</html>
