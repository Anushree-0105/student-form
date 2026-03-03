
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

// Check login
if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit();
}

$id = $_SESSION['id'];

// Update logic
if(isset($_POST['update'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$stream = mysqli_real_escape_string($conn, $_POST['stream']);
$last_qualification = mysqli_real_escape_string($conn, $_POST['last_qualification']);

    $sql = "UPDATE students SET 
            name='$name',
            email='$email',
            stream='$stream',
            last_qualification='$last_qualification'
            WHERE id='$id'";

    if($conn->query($sql)){
        header("Location: profile.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}

// Fetch existing data
$sql = "SELECT * FROM students WHERE id='$id'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<h2>Update Profile</h2>

<form method="POST">
    Name: <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br><br>
    Email: <input type="email" name="email" value="<?php echo $row['email']; ?>" required><br><br>

    Stream:
    <select name="stream">
        <option <?php if($row['stream']=="Computer Science") echo "selected"; ?>>Computer Science</option>
        <option <?php if($row['stream']=="Electrical Engineering") echo "selected"; ?>>Electrical Engineering</option>
        <option <?php if($row['stream']=="Civil Engineering") echo "selected"; ?>>Civil Engineering</option>
        <option <?php if($row['stream']=="Medical") echo "selected"; ?>>Medical</option>
        <option <?php if($row['stream']=="Chemistry") echo "selected"; ?>>Chemistry</option>
    </select><br><br>

    Qualification:
    <select name="last_qualification">
        <option <?php if($row['last_qualification']=="High School") echo "selected"; ?>>High School</option>
        <option <?php if($row['last_qualification']=="Diploma") echo "selected"; ?>>Diploma</option>
        <option <?php if($row['last_qualification']=="Bachelor's Degree") echo "selected"; ?>>Bachelor's Degree</option>
    </select><br><br>

    <button type="submit" name="update">Update</button>
</form>

<br>
<a href="profile.php">Back to Profile</a>

</div>

</body>
</html>