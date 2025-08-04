<?php
require_once '../classes/database.php';

// Initialize the database
$db = new Database();
$conn = $db->connect();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get JSON data from the request body
    $jsonData = file_get_contents('php://input');
    $data = json_decode($jsonData, true);

    if (isset($data['image'])) {
        // Decode the base64 image
        $imageData = base64_decode($data['image']);

        // Insert the image into the database with the capture date
        $stmt = $conn->prepare("INSERT INTO images (image_data, detection_Date, incubatorNo) VALUES (:image_data, NOW(), 'incubator1')");
        $stmt->bindParam(':image_data', $imageData, PDO::PARAM_LOB);
        $stmt->execute();
        echo "Image saved successfully.";
    } else {
        echo "Invalid data.";
    }
} else {
    echo "Invalid request method.";
}
?>