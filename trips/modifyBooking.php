<?php
include "../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'];
$checkIn = $data['checkIn'];
$checkOut = $data['checkOut'];
$guests = $data['guests'];

$conn->query(
  "UPDATE trips SET checkIn='$checkIn', checkOut='$checkOut', guests=$guests WHERE id=$id"
);

echo json_encode(["status" => "success"]);
