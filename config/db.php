<?php
$conn = new mysqli("localhost", "root", "", "bhromonbondhu");
if ($conn->connect_error) {
  die(json_encode(["error" => "DB Connection Failed"]));
}

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
?>
