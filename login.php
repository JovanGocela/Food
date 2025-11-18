<?php
session_start();
$_SESSION = array();
include "connection.php";
if(isset($_POST['login_button'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = mysqli_query($connect, "SELECT * FROM user WHERE username = '$username' AND password = '$password'");
    
    if(mysqli_num_rows($result) == 1){
        $user = mysqli_fetch_assoc($result);
        $_SESSION['username'] = $username;
        $_SESSION['isAdmin'] = $user['isAdmin'];
        
        if($user['isAdmin'] == 1){
            header("location: admin_dashboard.php");
        } else {
            header("location: user_dashboard.php");
        }
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
if(isset($_SESSION['username'])){
    if($_SESSION['isAdmin'] == 1){
        header("location: admin_dashboard.php");
    } else {
        header("location: user_dashboard.php");
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In</title>
</head>
<body>
    <h1>Log In Here!</h1>
    
    <?php if(isset($error)) { ?>
        <p style="color: red;"><?php echo $error; ?></p>
    <?php } ?>

    <form method="post">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" placeholder="Enter Username" required><br><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" placeholder="Enter Password" required><br><br>

        <button type="submit" name="login_button">Log In</button>
    </form>
</body>
</html>