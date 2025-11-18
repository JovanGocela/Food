<?php
 include "connection.php";

 if(isset($_POST['search_button'])){
    $search =$_POST['search'];

    header("location:admin_dashboard.php?querysearch=$search");
 }

 if(isset($_GET['delete_operation'])){
    echo "Deleted Successfully!";
 }

 if(isset($_GET['update_operation'])){
    echo "Updated Successfully!";
 }

 if(isset($_POST['logout_button'])){
    header("location:login.php");
    session_unset();

 }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
</head>
<style>
        body{
            display: flex;
            flex-direction: column;
            align-items: center;
        } table{
            margin: 20px auto;
            border-collapse: collapse;
        } th,td{
            padding: 10px;
            text-align: left;
        }
</style>    
<body>
    <a href="add_food.php">Add Food</a><br><br>
    <form method = 'post'>
        <input type="text" name="search" placeholder="Search" required>
        <button type="submit" name="search_button">Search</button>
    </form>
    <table border="1" cellspacing="0" cellpadding="5">
        <thead>
            <tr>
                <th>Name</th>
                <th>Price</th>
                <th>Action</th>
            </tr>
    </thead>
    <tbody>
            <?php
                if(isset($_GET['querysearch'])){
                    $querysearch = $_GET['querysearch'];
                    $result = mysqli_query($connect,"SELECT * FROM food WHERE
                    foodName LIKE '%$querysearch%' or
                    foodPrice LIKE '%$querysearch%'
                    "); 
                } else{
                    $result = mysqli_query($connect,"SELECT * FROM food");
                } while ($row = mysqli_fetch_assoc($result)){
                    echo '
                            <tr>   
                                <td>'.$row['foodName'].'</td>
                                <td>'.$row['foodPrice'].'</td>
                                <td>
                                    <button><a href="delete_food.php?deleteid='.$row['foodID'].'">Delete</button>
                                    <button><a href="update_food.php?updateid='.$row['foodID'].'">Update</button>
                                </td>
                            </tr>
                    ';

                }
            ?>
            <form method='post'>
            <button type="submit" name="logout_button">Log Out</button>
            </form>
    </tbody>
    </table>    
</body>
</html>