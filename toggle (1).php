<?php
$servername = "sql303.infinityfree.com";
$username = "if0_42435122";
$password = "WYelUb7bvpxW";
$dbname = "if0_42435122_shmokh";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_GET['id'];

$sql = "SELECT status FROM user WHERE id = $id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

if ($row['status'] == 0) {
    $status = 1;
} else {
    $status = 0;
}

$sql = "UPDATE user SET status = $status WHERE id = $id";
$conn->query($sql);

$conn->close();

header("Location: index.php");
exit();
?>