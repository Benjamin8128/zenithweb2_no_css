<!DOCTYPEhtml>

<html>

<body>
<center>
<?php include __DIR__ . '/includes/header.php'; ?>
<h2>Staff Forms</h2>

<form action="createstaffprocess.php" method="post">

<label for="name">Name:</label><br>
<input type="text"id="name"name="name"><br>
<label for="address">Address:</label><br>
<input type="text"id="address"name="address"><br>
<label for="qlf">qualification:</label><br>
<input type="text"id="qlf"name="qlf"><br><br>
<input type="submit" name="create" value="add" class="btn btn-primary">

</form>

<p>if you click the "submt" button,
the form-data will be sent to a page called "/action_page.php".</p>
<?php include __DIR__ . '/includes/footer.php'; ?>
</center>
</body>

</html>