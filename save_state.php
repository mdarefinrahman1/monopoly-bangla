<?php
include 'db.php';
header("Access-Control-Allow-Origin: *");

$user = $_POST['username'];
$xp = $_POST['xp'];
$rank = $_POST['rank'];
$balance = $_POST['balance'] ?? 0;
$last_match = $_POST['last_match'] ?? '';

$stmt = $conn->prepare("UPDATE users SET xp=?, rank=?, balance=?, last_match=? WHERE username=?");
$stmt->bind_param("issss", $xp, $rank, $balance, $last_match, $user);
$stmt->execute();
echo json_encode(["status" => "updated"]);