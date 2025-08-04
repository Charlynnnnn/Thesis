<?php
// fetch_data.php
include '../webpages/config.php';

$sql = "SELECT temperature, humidity FROM incubator ORDER BY id DESC LIMIT 1";
$result = $db->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo json_encode($row);
} else {
    echo json_encode(["temperature" => "N/A", "humidity" => "N/A"]);
}

$db->close();
?>