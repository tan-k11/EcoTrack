<?php include 'header.php'; ?>
<style>
    .aqi-page-wrapper {
        min-height: calc(100vh - 80px);
        background: linear-gradient(135deg, #f0fdf4 0%, #e0f2fe 100%);
        padding: 4rem 1rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        font-family: 'Outfit', sans-serif;
    }
    .aqi-hero-text {
        text-align: center;
        margin-bottom: 3rem;
        animation: fadeInDown 0.8s ease-out;
    }
    .aqi-hero-text h2 {
        font-size: 3rem;
        color: #1e293b;
        margin-bottom: 1rem;
        font-weight: 700;
        background: -webkit-linear-gradient(45deg, #10b981, #059669);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .aqi-hero-text p {
        color: #64748b;
        font-size: 1.2rem;
        max-width: 600px;
        margin: 0 auto;
        line-height: 1.6;
    }
    .aqi-container {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        padding: 3rem 2.5rem;
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.08), inset 0 1px 0 rgba(255,255,255,1);
        text-align: center;
        width: 100%;
        max-width: 480px;
        animation: fadeInUp 0.8s ease-out;
        transition: transform 0.3s ease;
    }
    .aqi-container:hover {
        transform: translateY(-5px);
    }
    .aqi-container h3 {
        color: #334155;
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 2rem;
    }
    .form-group {
        margin-bottom: 1.5rem;
        text-align: left;
    }
    .form-group label {
        display: block;
        font-weight: 500;
        color: #475569;
        margin-bottom: 0.5rem;
        font-size: 0.95rem;
    }
    .form-group input {
        width: 100%;
        padding: 1rem 1.2rem;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 1rem;
        font-family: inherit;
        background: white;
        transition: all 0.3s ease;
        box-sizing: border-box;
    }
    .form-group input:focus {
        outline: none;
        border-color: #10b981;
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        background: white;
    }
    .btn-submit {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        border: none;
        padding: 1rem;
        border-radius: 12px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        width: 100%;
        box-shadow: 0 4px 6px rgba(16, 185, 129, 0.2);
    }
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(16, 185, 129, 0.3);
    }
    .btn-submit:active {
        transform: translateY(0);
    }
    #aqiResult {
        margin-top: 2.5rem;
        display: none;
        animation: scaleIn 0.5s ease-out;
    }
    #cityLabel {
        font-size: 1.2rem;
        color: #334155;
        font-weight: 600;
        margin-bottom: 1rem;
    }
    .aqi-value {
        font-size: 3.5rem;
        font-weight: 800;
        margin: 1rem 0;
        padding: 1.5rem;
        border-radius: 20px;
        display: block;
        color: white;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        transition: background-color 0.5s ease;
    }
    #aqiStatus {
        font-weight: 700;
        font-size: 1.4rem;
        margin-top: 1rem;
        margin-bottom: 0.5rem;
    }
    .credit-text {
        font-size: 0.85rem;
        color: #94a3b8;
        margin-top: 1.5rem;
    }
    
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeInDown {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes scaleIn {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }
</style>

    <div class="aqi-page-wrapper">
        <div class="aqi-hero-text">
            <h2>Local Air Quality Tracker 🌫️</h2>
            <p>Check the real-time Air Quality Index (AQI) of any city worldwide, powered by advanced public REST APIs.</p>
        </div>

        <div class="aqi-container">
            <h3>Check Air Quality</h3>
            <div class="form-group">
                <label for="city">Enter City Name:</label>
                <input type="text" id="city" placeholder="e.g. London, Mumbai, New York" required>
            </div>
            <button class="btn-submit" onclick="fetchAQI()">Get AQI Data</button>

            <!-- Dynamic UI Updates via JS -->
            <div id="aqiResult">
                <h4 id="cityLabel"></h4>
                <div id="aqiBox" class="aqi-value"></div>
                <p id="aqiStatus"></p>
                <p class="credit-text">Data provided by Open-Meteo API</p>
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

            // Open-Meteo API integration
            let geoUrl = `https://geocoding-api.open-meteo.com/v1/search?name=${encodeURIComponent(city)}&count=1&format=json`;

            try {
                let geoResponse = await fetch(geoUrl);
                let geoData = await geoResponse.json();

                if (geoData.results && geoData.results.length > 0) {
                    let location = geoData.results[0];
                    let lat = location.latitude;
                    let lon = location.longitude;
                    let locationName = location.name + (location.country ? `, ${location.country}` : "");

                    let aqiUrl = `https://air-quality-api.open-meteo.com/v1/air-quality?latitude=${lat}&longitude=${lon}&current=us_aqi`;
                    let aqiResponse = await fetch(aqiUrl);
                    let aqiData = await aqiResponse.json();

                    if (aqiData.current && aqiData.current.us_aqi !== undefined) {
                        let value = aqiData.current.us_aqi;
                        
                        cityLabel.innerText = `Air Quality in ${locationName}`;
                        aqiBox.innerText = `${value} AQI`;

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
                        alert("Could not fetch air quality data for this location.");
                        resultContainer.style.display = "none";
                    }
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

<?php include 'footer.php'; ?>
