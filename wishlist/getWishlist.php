<?php
include "../config/db.php";

$user_id = 1;

$result = $conn->query("SELECT * FROM wishlist WHERE user_id=$user_id");
$data = [];

while ($row = $result->fetch_assoc()) {
  $data[] = $row;
}

echo json_encode($data);