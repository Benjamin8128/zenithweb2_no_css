<?php
include('connect.php');

	$name=$_POST['name'];
    $dob=$_POST['dob'];
    $address=$_POST['address'];
	$depo=$_POST['depo'];
   
    

if (isset($_POST["create"])) {
    $name = mysqli_real_escape_string($db_con, $_POST["name"]);
    $dob = mysqli_real_escape_string($db_con, $_POST["dob"]);
    $address = mysqli_real_escape_string($db_con, $_POST["address"]);
    $depo = mysqli_real_escape_string($db_con, $_POST["depo"]);
	
    $sqlInsert = "INSERT INTO customer(name , dob , address , depo) VALUES ('$name','$dob','$address', '$depo')";
    if(mysqli_query($db_con,$sqlInsert)){
        session_start();
        $_SESSION["create"] = "customer Added Successfully!";
        header("Location:viewcustomer.php");
    }else{
        die("Something went wrong");
    }
}


    


?>