<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Air Quality Tracker - EcoAware</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .aqi-container {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 500px;
            margin: 0 auto;
        }
        .aqi-value {
            font-size: 3rem;
            font-weight: bold;
            margin: 1rem 0;
            padding: 1rem;
            border-radius: 5px;
            display: inline-block;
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
        <h2>Local Air Quality Tracker 🌫️</h2>
        <p>Check the Air Quality Index (AQI) of your city or region using public REST APIs.</p>

        <div class="aqi-container">
            <h3>Check Air Quality</h3>
            <div class="form-group" style="text-align:left;">
                <label for="city">Enter City Name:</label>
                <input type="text" id="city" placeholder="e.g. London, Mumbai, New York" required>
            </div>
            <button class="btn btn-primary" onclick="fetchAQI()" style="width:100%;">Get AQI Data</button>

            <!-- Dynamic UI Updates via JS -->
            <div id="aqiResult" style="margin-top:2rem; display:none;">
                <h4 id="cityLabel"></h4>
                <div id="aqiBox" class="aqi-value"></div>
                <p id="aqiStatus" style="font-weight:bold; font-size:1.2rem;"></p>
                <p style="font-size:0.9rem; color: #666;">Data provided by OpenAQ API</p>
            </div>
        </div>
    </div>

    <!-- JavaScript Implementation -->
    <script>
        // Fetch API request handler
        async function fetchAQI() {
            let city = document.getElementById("city").value.trim();
            if (city === "") {
                alert("Please enter a city name.");
                return;
            }

            let resultContainer = document.getElementById("aqiResult");
            let aqiBox = document.getElementById("aqiBox");
            let aqiStatus = document.getElementById("aqiStatus");
            let cityLabel = document.getElementById("cityLabel");

            // OpenAQ Public API integration
            let url = `https://api.openaq.org/v2/latest?city=${encodeURIComponent(city)}&limit=1`;

            try {
                let response = await fetch(url);
                let data = await response.json();

                if (data.results && data.results.length > 0) {
                    // Get the latest measurement PM2.5 or PM10
                    let measure = data.results[0].measurements[0];
                    let value = measure.value.toFixed(1);
                    
                    cityLabel.innerText = `Air Quality in ${data.results[0].city}`;
                    aqiBox.innerText = `${value} ${measure.parameter}`;

                    // Update UI Dynamically
                    if (value <= 50) {
                        aqiBox.style.backgroundColor = "#4caf50";
                        aqiBox.style.color = "white";
                        aqiStatus.innerText = "Status: Good";
                        aqiStatus.style.color = "#4caf50";
                    } else if (value <= 100) {
                        aqiBox.style.backgroundColor = "#ffeb3b";
                        aqiBox.style.color = "black";
                        aqiStatus.innerText = "Status: Moderate";
                        aqiStatus.style.color = "#fbc02d";
                    } else {
                        aqiBox.style.backgroundColor = "#f44336";
                        aqiBox.style.color = "white";
                        aqiStatus.innerText = "Status: Poor";
                        aqiStatus.style.color = "#d32f2f";
                    }

                    resultContainer.style.display = "block";
                } else {
                    alert("No data found for this city. Please try another.");
                    resultContainer.style.display = "none";
                }

            } catch (error) {
                console.error("API Fetch Error:", error);
                alert("Error fetching API data. Check console for details.");
            }
        }
    </script>

    <footer>
        <p>&copy; 2026 EcoAware Platform. All rights reserved.</p>
    </footer>
</body>
</html>
