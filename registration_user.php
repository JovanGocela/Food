<?php
include "connection.php";

if(isset($_POST['submit_button'])){
    $userID = $_POST['userID'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    $checkQuery = mysqli_query($connect, "SELECT COUNT(*) as total FROM user");
    $row = mysqli_fetch_assoc($checkQuery);
    $totalUsers = $row['total'];
    
    $isAdmin = ($totalUsers == 0) ? 1 : 0;

    $result = mysqli_query($connect,"INSERT INTO user(userID,username,password,isAdmin) VALUES ('$userID','$username','$password','$isAdmin')");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register User</title>
</head>
<body>
    <a href="login.php">Back to Log In</a>
    <h1>Register User</h1>

    <form method='post'>
        <label for="userID">User ID</label>
        <input type="text" id="userID" name="userID" placeholder="Enter User ID:" required><br><br>

        <label for="username">Username:</label>
        <input type="text" id="username" name="username" placeholder="Enter Username:" required><br><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" placeholder="Enter Password:" required><br><br>

        <button type="submit" name="submit_button">Register</button>
    </form>
</body>
</html>