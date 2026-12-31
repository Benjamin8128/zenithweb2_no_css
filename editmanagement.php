<!DOCTYPE html>
<html>
<head>
<title>View management Information </title>
 <link rel="icon" href="pic.jpg" type="image/icon type">
</head>

<center>
<h1>UPDATE MANAGEMENT RECORD</h1>
<body>
    
        <form action="editmanagementprocess.php" method="post">
            <?php 
            
            if (isset($_GET['id'])) {
                include("connect.php");
                $id = $_GET['id'];
                $sql = "SELECT * FROM management WHERE id=$id";
                $result = mysqli_query($db_con,$sql);
                $row = mysqli_fetch_array($result);
                ?>
				<P> </P>
				
                     <div class="form-elemnt my-4">
			<label for="name">Name</label>
                <input type="text" class="form-control" name="name" placeholder="Book Title:" value="<?php echo $row["name"]; ?>">
            </div><br>
            <div class="form-elemnt my-4">
			<label for="qlf">Qualification</label>
                <input type="text" class="form-control" name="qualification" placeholder="Author Name:" value="<?php echo $row["qualification"]; ?>">
            </div><br>
			<div class="form-elemnt my-4">
			<label for="address">address</label>
                <input type="text" class="form-control" name="address" placeholder="Author Name:" value="<?php echo $row["address"]; ?>">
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