<?php
$host = "sql206.infinityfree.com"; // স্ক্রিনশট অনুযায়ী
$user = "if0_41813256";            // স্ক্রিনশট অনুযায়ী
$pass = "RAIYAN2009";           // আপনার একাউন্টের পাসওয়ার্ড দিন
$dbname = "if0_41813256_game_data";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>