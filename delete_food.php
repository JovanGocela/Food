<?php
    include "connection.php";

    $id = $_GET['deleteid'];

    $result= mysqli_query($connect,"DELETE FROM food WHERE foodID = $id");

    header("location:admin_dashboard.php?delete_opearation=success");
?>