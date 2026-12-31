<?php
include('connect.php');

	$name=$_POST['name'];
    $dob=$_POST['dob'];
    $address=$_POST['address'];
	$depo=$_POST['depo'];
    
    




if (isset($_POST["edit"])) {
    $name = mysqli_real_escape_string($db_con, $_POST["name"]);
    $dob = mysqli_real_escape_string($db_con, $_POST["dob"]);
    $address = mysqli_real_escape_string($db_con, $_POST["address"]);
    $depo = mysqli_real_escape_string($db_con, $_POST["depo"]);
    $id = mysqli_real_escape_string($db_con, $_POST["id"]);
    $sqlUpdate = "UPDATE customer SET name = '$name', dob = '$dob', address = '$address', depo = '$depo' WHERE id='$id'";
    if(mysqli_query($db_con,$sqlUpdate)){
        session_start();
        $_SESSION["update"] = "customer Record Updated Successfully!";
        header("Location:viewcustomer.php");
    }else{
        die("Something went wrong");
    }
	}

	

?>