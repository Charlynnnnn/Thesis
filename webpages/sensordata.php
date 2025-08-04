<?php
require 'config.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Log function
function logMessage($message) {
    $logFile = 'sensor_log.txt';
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[$timestamp] $message\n", FILE_APPEND);
}

logMessage("Received request: " . print_r($_POST, true));

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $api_key = isset($_POST["api_key"]) ? escape_data($_POST["api_key"]) : '';

    if($api_key == PROJECT_API_KEY) {
        if (isset($_POST['temperature']) && isset($_POST['humidity'])) {
            $temperature = escape_data($_POST["temperature"]);
            $humidity = escape_data($_POST["humidity"]);

            $sql = "INSERT INTO incubator(incubatorNo, temperature, humidity, date)
                VALUES('incubator1', '".$temperature."','".$humidity."','".date("Y-m-d H:i:s")."')";

            logMessage("Executing SQL: $sql");

            if($db->query($sql) === FALSE) {
                $error = "Error: " . $sql . "<br>" . $db->error;
                echo $error;
                logMessage($error);
            } else {
                $response = "OK. INSERT ID: " . $db->insert_id;
                echo $response;
                logMessage($response);
            }
        } else {
            $error = "Missing temperature or humidity data";
            echo $error;
            logMessage($error);
        }
    } else {
        $error = "Wrong API Key";
        echo $error;
        logMessage($error);
    }
} else {
    $error = "No HTTP POST request found";
    echo $error;
    logMessage($error);
}

function escape_data($data) {
    global $db;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $db->real_escape_string($data);
}
?>