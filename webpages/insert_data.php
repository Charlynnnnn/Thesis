<?php
ob_start(); // Start output buffering to prevent accidental output

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../classes/database.php'; // Adjust the path as necessary

// Read JSON input
$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

// Validate data format
if (is_null($data) || !is_array($data)) {
    echo json_encode(["success" => false, "message" => "Invalid data format"]);
    exit;
}

$db = new Database();
$conn = $db->connect();

if (!$conn) {
    echo json_encode(["success" => false, "message" => "Database connection failed"]);
    exit;
}

// Define the fixed value for incubatorNo
$incubatorNo = "incubator1";

// Extract the base64 image and detection date from the data array
$annotated_image_base64 = $data['annotated_image'];
$detection_date = $data['detection_date'];

// Decode the base64 image to binary
$annotated_image_blob = base64_decode($annotated_image_base64);

// Use backticks around column names
$sql = "INSERT INTO fertility_status (`annotated_image`, `detection_date`, `incubatorNo`) 
        VALUES (:annotated_image, :detection_date, :incubatorNo)";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':annotated_image', $annotated_image_blob, PDO::PARAM_LOB);
$stmt->bindParam(':detection_date', $detection_date, PDO::PARAM_STR);
$stmt->bindParam(':incubatorNo', $incubatorNo, PDO::PARAM_STR);

if (!$stmt->execute()) {
    echo json_encode(["success" => false, "message" => "Error inserting data"]);
    exit;
}

// End output buffering and clean up
ob_end_clean();
echo json_encode(["success" => true, "message" => "Data inserted successfully"]);
?>