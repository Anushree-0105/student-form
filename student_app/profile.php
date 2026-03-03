<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<?php
include 'config/config.php';

// Check if user is logged in
if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit();
}

$id = $_SESSION['id'];

// Fetch user data
$sql = "SELECT * FROM students WHERE id='$id'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<h2>Profile Page</h2>

<p><strong>Name:</strong> <?php echo $row['name']; ?></p>
<p><strong>Email:</strong> <?php echo $row['email']; ?></p>
<p><strong>Stream:</strong> <?php echo $row['stream']; ?></p>
<p><strong>Last Qualification:</strong> <?php echo $row['last_qualification']; ?></p>

<br>

<a href="update.php">Update Details</a><br><br>
<a href="logout.php">Logout</a>
</div>

</body>
</html>