<?php
include('connect.php');

	$name=$_POST['name'];
    $position=$_POST['position'];
    $email=$_POST['email'];
	
   
    

if (isset($_POST["create"])) {
    $name = mysqli_real_escape_string($db_con, $_POST["name"]);
    $position = mysqli_real_escape_string($db_con, $_POST["position"]);
    $email = mysqli_real_escape_string($db_con, $_POST["email"]);

	
    $sqlInsert = "INSERT INTO admin(name , position , email) VALUES ('$name','$position','$email')";
    if(mysqli_query($db_con,$sqlInsert)){
        session_start();
        $_SESSION["create"] = "admin Added Successfully!";
        header("Location:viewadmin.php");
    }else{
        die("Something went wrong");
    }
}


    


?>