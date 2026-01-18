<?php
include "../config/db.php";

$result = $conn->query("SELECT * FROM community_posts ORDER BY id DESC");
$posts = [];

while ($row = $result->fetch_assoc()) {
  $posts[] = $row;
}

echo json_encode($posts);