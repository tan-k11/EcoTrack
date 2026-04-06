<?php
// Simple REST API returning JSON responses directly from DB
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

include 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // Fetch latest 10 events
    $sql = "SELECT id, event_name, event_date, location, description FROM events ORDER BY event_date ASC LIMIT 10";
    $result = $conn->query($sql);

    $events = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $events[] = $row;
        }
    }
    echo json_encode(['status' => 'success', 'data' => $events]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid Request Method']);
}
$conn->close();
?>
