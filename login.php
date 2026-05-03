<?php
include 'db.php';
header("Access-Control-Allow-Origin: *");

$user = $_POST['username'];
$pass = $_POST['password'];

$result = $conn->query("SELECT * FROM users WHERE username='$user'");
if ($row = $result->fetch_assoc()) {
    if (password_verify($pass, $row['password'])) {
        echo json_encode(["status" => "success", "xp" => $row['xp'], "rank" => $row['rank']]);
    } else {
        echo json_encode(["status" => "error", "message" => "Wrong Password"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "User not found"]);
}
?>
<?php
session_start();
include 'db.php';
header("Access-Control-Allow-Origin: *");

$user = $_POST['username'];
$pass = $_POST['password'];

$result = $conn->query("SELECT * FROM users WHERE username='$user'");
if ($row = $result->fetch_assoc()) {
    if (password_verify($pass, $row['password'])) {
        $_SESSION['username'] = $row['username'];
        $_SESSION['xp'] = $row['xp'];
        $_SESSION['rank'] = $row['rank'];
        $_SESSION['balance'] = $row['balance'];
        echo json_encode(["status" => "success", "xp" => $row['xp'], "rank" => $row['rank']]);
    } else {
        echo json_encode(["status" => "error", "message" => "Wrong Password"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "User not found"]);
}
?>