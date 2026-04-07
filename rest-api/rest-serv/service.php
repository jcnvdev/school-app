<?php
// Set headers for security and JSON handling
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");

// 1. Capture incoming JSON data
$inputData = file_get_contents("php://input");
$request = json_decode($inputData, true);

// Fallback for non-JSON (Other PL compatibility)
if (!$request) {
    $request = $_POST;
}

// 2. Allow only POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $user_id = $request['user_id'] ?? '';

    // Validate input
    if (empty($user_id)) {
        echo json_encode([
            "status" => "error",
            "message" => "user_id is required"
        ]);
        exit;
    }

    // 3. DATABASE CONNECTION
    $conn = new mysqli("localhost", "root", "", "student");

    if ($conn->connect_error) {
        echo json_encode([
            "status" => "error",
            "message" => "Database connection failed"
        ]);
        exit;
    }

    // 4. QUERY
    $stmt = $conn->prepare("SELECT registered FROM users WHERE user_id = ?");
    $stmt->bind_param("s", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Default value
    $is_registered = "N";

    if ($row = $result->fetch_assoc()) {
        // Assuming 'registered' column stores Y/N or 1/0
        if ($row['registered'] == "Y" || $row['registered'] == 1) {
            $is_registered = "Y";
        }
    }

    // 5. RESPONSE
    echo json_encode([
        "status" => "success",
        "user_id" => $user_id,
        "is_registered" => $is_registered
    ]);

    // Close connections
    $stmt->close();
    $conn->close();

} else {
    http_response_code(405);
    echo json_encode([
        "status" => "error",
        "message" => "Only POST method allowed"
    ]);
}
?>