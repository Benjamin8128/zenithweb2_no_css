<?php
include('connect.php');

	$name=$_POST['name'];
    $qualification=$_POST['qualification'];
    $address=$_POST['address'];
	
    
    




if (isset($_POST["edit"])) {
    $name = mysqli_real_escape_string($db_con, $_POST["name"]);
    $qualification = mysqli_real_escape_string($db_con, $_POST["qualification"]);
    $address = mysqli_real_escape_string($db_con, $_POST["address"]);
    $id = mysqli_real_escape_string($db_con, $_POST["id"]);
    $sqlUpdate = "UPDATE management SET name = '$name', qualification = '$qualification', address = '$address' WHERE id='$id'";
    if(mysqli_query($db_con,$sqlUpdate)){
        session_start();
        $_SESSION["update"] = "management Record Updated Successfully!";
        header("Location:viewmanagement.php");
    }else{
        die("Something went wrong");
    }
	}

	

?>