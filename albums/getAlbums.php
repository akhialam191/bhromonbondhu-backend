<?php
include "../config/db.php";

$result = $conn->query("SELECT * FROM albums");
$albums = [];

while ($row = $result->fetch_assoc()) {
  $albums[] = $row;
}

echo json_encode($albums);