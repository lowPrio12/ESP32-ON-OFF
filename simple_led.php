<?php
// simple_led.php - Backend API
header('Content-Type: text/plain');
header('Access-Control-Allow-Origin: *');

$conn = new mysqli('localhost', 'root', '', 'esp32_led');

if ($conn->connect_error) {
    die("0");
}

if (isset($_GET['set'])) {
    $state = $_GET['set'] == '1' ? 1 : 0;
    $conn->query("UPDATE led_status SET led_state = $state WHERE id = 1");
    echo $state;
} else {
    $result = $conn->query("SELECT led_state FROM led_status WHERE id = 1");
    $row = $result->fetch_assoc();
    echo $row['led_state'];
}

$conn->close();
?>