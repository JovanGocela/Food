<?php
    include "connection.php";

    if(isset($_POST['submit_button'])){
        $foodID = $_POST['foodID'];
        $foodName = $_POST['foodName'];
        $foodPrice = $_POST['foodPrice'];

        $result = mysqli_query($connect,"INSERT INTO food (foodID,foodName,foodPrice) VALUES ('$foodID','$foodName','$foodPrice')");
    }


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Food</title>
</head>
<body>
        <a href="admin_dashboard.php">Back to Display</a>
        <h1>Add Food</h1>

        <form method ='post'>
            <label for ="foodID">Food ID:</label>
            <input type="text" id="foodID" name="foodID" placeholder="Enter Food ID:" required><br><br>

            <label for ="foodName"> Food Name:</label>
            <input type="text" id="foodName" name="foodName" placeholder="Enter FoodName:" required><br><br>

            <label for ="foodPrice"> Food Price:</label>
            <input type="text" id="foodPrice" name="foodPrice" placeholder="Enter Food Price:" required><br><br>
            
            <button type="submit"  name="submit_button">Add Food</button>
        </form>
</body>
</html>