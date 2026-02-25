<?php
header('Content-Type: application/json');
$conn = new mysqli("localhost", "root", "", "country_db");

if ($conn->connect_error) {
    die(json_encode(["error" => "Failed"]));
}

$result = $conn->query("SELECT name, capital, flag_url FROM countries");
$data = [];

while($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
$conn->close();
?>