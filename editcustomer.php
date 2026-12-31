<!DOCTYPE html>
<html>
<head>
<title>View Customer Information </title>
 <link rel="icon" href="pic.jpg" type="image/icon type">
</head>

<center>
<h1>UPDATE CUSTOMER RECORD</h1>
   
<body>
    
        <form action="editcustomerprocess.php" method="post">
            <?php 
            
            if (isset($_GET['id'])) {
                include("connect.php");
                $id = $_GET['id'];
                $sql = "SELECT * FROM customer WHERE id=$id";
                $result = mysqli_query($db_con,$sql);
                $row = mysqli_fetch_array($result);
                ?>
				<P> </P>
				
                     <div class="form-elemnt my-4">
			<label for="name">Name</label>
                <input type="text" class="form-control" name="name" placeholder="Book Title:" value="<?php echo $row["name"]; ?>">
            </div><br>
            <div class="form-elemnt my-4">
			<label for="dob">Date of Birth</label>
                <input type="date" class="form-control" name="dob" placeholder="Author Name:" value="<?php echo $row["dob"]; ?>">
            </div><br>
			<div class="form-elemnt my-4">
			<label for="address">Address</label>
                <input type="text" class="form-control" name="address" placeholder="Author Name:" value="<?php echo $row["address"]; ?>">
            </div><br>
			<div class="form-elemnt my-4">
			<label for="depo">Balance</label>
                <input type="text" class="form-control" name="depo" placeholder="Author Name:" value="<?php echo $row["depo"]; ?>">
            </div><br>
			
             <input type="hidden" value="<?php echo $id; ?>" name="id">
            <div class="form-element my-4">
                <input type="submit" name="edit" value="Edit Record" class="btn btn-primary">
            </div>
                <?php
            }else{
                echo "<h3>Chridren Record Does Not Exist</h3>";
            }
            ?>
           
        </form>
      </center>  
        
    </div>
</body>
</html>