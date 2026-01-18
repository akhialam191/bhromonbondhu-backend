<?php
include "../config/db.php";

$user_id = 1; // temporary (later from session/JWT)

$result = $conn->query("SELECT * FROM trips WHERE user_id=$user_id");
$data = [];

while ($row = $result->fetch_assoc()) {
  $row['services'] = ["Accommodation", "Local Guide", "Meals"];
  $data[] = $row;
}

echo json_encode($data);