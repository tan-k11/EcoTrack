<?php
include 'db.php';

// Ensure table has all columns (Migration for existing tables)
$cols = [
    "is_in_person" => "TINYINT(1) DEFAULT 0",
    "min_people"   => "INT DEFAULT 0",
    "status"       => "ENUM('pending', 'approved', 'rejected') DEFAULT 'pending'",
    "keywords"     => "TEXT",
    "proposed_by"  => "INT(6) UNSIGNED"
];

foreach ($cols as $col => $type) {
    $res = $conn->query("SHOW COLUMNS FROM events LIKE '$col'");
    if ($res->num_rows == 0) {
        $conn->query("ALTER TABLE events ADD $col $type");
    }
}

// Dummy initiatives data
$initiatives = [
    ["Urban Rooftop Gardens", "2026-05-10", "Mumbai, India", "Encouraging city dwellers to grow their own vegetables on terrace spaces.", 1, 10, "approved", "garden, urban, vegetable, mumbai, rooftop"],
    ["Plastic-Free Beaches", "2026-06-12", "Goa, India", "Weekly beach cleanup drive targeting microplastics and ghost nets.", 1, 20, "approved", "cleanup, beach, ocean, plastic, goa"],
    ["Solar Power for Schools", "2026-07-20", "Delhi, India", "Installing affordable solar panels in government-aided schools.", 0, 0, "pending", "solar, energy, school, delhi, renewable"],
    ["Miyawaki Forest Drive", "2026-04-15", "Pune, India", "Creating dense native forests in small urban plots using the Miyawaki method.", 1, 15, "approved", "forest, tree, urban, pune, miyawaki"],
    ["Bicycle Only Sundays", "2026-08-05", "Bangalore, India", "Promoting zero-emission travel by closing key roads for cars on Sundays.", 1, 50, "approved", "bicycle, cycling, zero emission, bangalore, travel"],
    ["Rainwater Harvesting Workshop", "2026-09-10", "Chennai, India", "Live demonstrations on building low-cost rainwater harvesting pits.", 1, 5, "pending", "water, rain, harvesting, chennai, workshop"],
    ["E-Waste Collection Drive", "2026-10-15", "Hyderabad, India", "Safe disposal and recycling of old electronics and batteries.", 1, 0, "approved", "electronics, recycling, e-waste, hyderabad, disposal"],
    ["Native Seed Bombing", "2026-05-25", "Jaipur, India", "Distributing and throwing seed bombs in arid regions before monsoon.", 1, 25, "approved", "seed, tree, green, jaipur, reforestation"],
    ["Composting 101", "2026-11-01", "Kolkata, India", "Online webinar on converting kitchen waste into organic manure.", 0, 0, "approved", "compost, manure, kitchen, organic, kolkata, online"],
    ["Air Quality Awareness Walk", "2026-12-05", "Gurgaon, India", "A slow marathon to raise awareness about PM2.5 levels and health.", 1, 30, "rejected", "air, aqi, walk, pm2.5, health, gurgaon"],
    ["River Rejuvenation Project", "2026-06-25", "Varanasi, India", "Community-led cleaning of ghats and restoring riverbank vegetation.", 1, 40, "pending", "river, cleaning, varanasi, ghat, water"],
    ["LED Transition Campaign", "2026-07-15", "Surat, India", "Subsidized distribution of LED bulbs to reduce energy consumption.", 1, 0, "approved", "energy, electricity, led, light, surat"],
    ["Vertical Farming Expo", "2026-08-20", "Ahmedabad, India", "Showcasing modern vertical hydroponic systems for small apartments.", 1, 10, "approved", "farming, vertical, hydroponics, ahmedabad, tech"],
    ["Mangrove Restoration", "2026-09-05", "Sundarbans, India", "Replanting saplings to protect coastal areas from cyclonic surges.", 1, 15, "approved", "mangrove, coastal, sundarbans, tree, nature"],
    ["Zero Waste Wedding Guide", "2026-12-20", "Online", "Digital toolkit for planning eco-friendly and minimal waste weddings.", 0, 0, "approved", "wedding, waste, zero waste, digital, online"]
];

$stmt = $conn->prepare("INSERT INTO events (event_name, event_date, location, description, is_in_person, min_people, status, keywords) VALUES (?,?,?,?,?,?,?,?)");

foreach ($initiatives as $init) {
    // Check if it already exists to avoid duplicates
    $check = $conn->prepare("SELECT id FROM events WHERE event_name = ?");
    $check->bind_param("s", $init[0]);
    $check->execute();
    $check->store_result();
    
    if ($check->num_rows == 0) {
        $stmt->bind_param("ssssiiss", $init[0], $init[1], $init[2], $init[3], $init[4], $init[5], $init[6], $init[7]);
        $stmt->execute();
    }
    $check->close();
}

$stmt->close();
$conn->close();

echo "Dummy data seeded successfully!";
?>
