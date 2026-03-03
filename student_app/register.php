<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<?php
include 'config/config.php';

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $stream = $_POST['stream'];
    $last_qualification = $_POST['last_qualification'];

    // Check if email already exists
    $check = "SELECT * FROM students WHERE email='$email'";
    $result = $conn->query($check);

    if($result->num_rows > 0){
        echo "<p style='color:red;'>Email already registered!</p>";
    } else {

        $sql = "INSERT INTO students (name, email, password, stream, last_qualification)
                VALUES ('$name', '$email', '$password', '$stream', '$last_qualification')";

        if($conn->query($sql)){
            echo "<p style='color:green;'>Registration Successful!</p>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
}
?>

<h2>Register</h2>

<form method="POST">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Password: <input type="password" name="password" required><br><br>

    Stream:
    <select name="stream">
        <option>Computer Science</option>
        <option>Electrical Engineering</option>
        <option>Civil Engineering</option>
        <option>Medical </option>
        <option>Chemistry</option>
    </select><br><br>

    Qualification:
    <select name="last_qualification">
        <option>High School</option>
        <option>Diploma</option>
        <option>Bachelor's Degree</option>
    </select><br><br>

    <button type="submit" name="register">Register</button>
</form>

<a href="login.php">Already Registered? Login</a>

</div>

</body>
</html>