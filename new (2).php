<?php
$servername = "sql303.infinityfree.com";
$username = "if0_42435122";
$password = "WYelUb7bvpxW";
$dbname = "if0_42435122_shmokh";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];

    $sql = "INSERT INTO user (name, age, status)
            VALUES ('$name', '$age', 0)";

    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully<br><br>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Task</title>
</head>
<body>

<form method="POST">
    Name:
    <input type="text" name="name" required><br><br>

    Age:
    <input type="number" name="age" required><br><br>

    <input type="submit" name="submit" value="Submit">
</form>

<br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Age</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

<?php
$sql = "SELECT * FROM user";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()){
    echo "<tr>";
    echo "<td>".$row['id']."</td>";
    echo "<td>".$row['name']."</td>";
    echo "<td>".$row['age']."</td>";
    echo "<td>".$row['status']."</td>";
    echo "<td><a href='toggle.php?id=".$row['id']."'>Toggle</a></td>";
    echo "</tr>";
}

$conn->close();
?>

</table>

</body>
</html>