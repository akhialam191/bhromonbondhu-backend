<?php
include "../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'];

$conn->query("UPDATE trips SET status='cancelled' WHERE id=$id");

echo json_encode(["status" => "cancelled"]);