<?php
    include "connection.php";

    $id = $_GET['updateid'];

    if(isset($_POST['submit_button'])){
        $foodID = $_POST['foodID'];
        $foodName = $_POST['foodName'];
        $foodPrice = $_POST['foodPrice'];

        $result = mysqli_query($connect,"UPDATE FOOD SET foodID = '$foodID',foodName = '$foodName', foodPrice='$foodPrice'");

        header("location:admin_dashboard.php?update_operation=success");
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Food Information</title>
</head>
<body>
        <h1>Edit Food Information</h1>
        <a href="admin_dashboard.php">Back at Display</a>

        <?php
        $result = mysqli_query($connect,"SELECT * FROM food WHERE foodID=$id");
        $row = mysqli_fetch_assoc($result);

        echo '
            <form method ="post">
            <label for ="foodID">Food ID:</label>
            <input value="'.$row['foodID'].'" type="text" id="foodID" name="foodID" placeholder="Enter Food ID:" required><br><br>

            <label for ="foodName"> Food Name:</label>
            <input value="'.$row['foodName'].'" type="text" id="foodName" name="foodName" placeholder="Enter FoodName:" required><br><br>

            <label for ="foodPrice"> Food Price:</label>
            <input value="'.$row['foodPrice'].'" type="text" id="foodPrice" name="foodPrice" placeholder="Enter Food Price:" required><br><br>
            
            <button type="submit"  name="submit_button">Save</button>
        </form>
        ';
        ?>
</body>
</html>