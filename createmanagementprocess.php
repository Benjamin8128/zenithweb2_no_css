<?php
include('connect.php');

	$name=$_POST['name'];
    $qlf=$_POST['qlf'];
    $address=$_POST['address'];
	
   
    

if (isset($_POST["create"])) {
    $name = mysqli_real_escape_string($db_con, $_POST["name"]);
    $qlf = mysqli_real_escape_string($db_con, $_POST["qlf"]);
    $address = mysqli_real_escape_string($db_con, $_POST["address"]);
    
	
    $sqlInsert = "INSERT INTO management(name , qlf , address) VALUES ('$name','$qlf','$address')";
    if(mysqli_query($db_con,$sqlInsert)){
        session_start();
        $_SESSION["create"] = "management Added Successfully!";
        header("Location:viewmanagement.php");
    }else{
        die("Something went wrong");
    }
}


    


?>