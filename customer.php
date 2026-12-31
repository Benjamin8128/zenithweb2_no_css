<!DOCTYPEhtml>

<html>

<body>
<center>
<?php include __DIR__ . '/includes/header.php'; ?>
<h2>Customer Forms</h2>

<form action="createcustomerprocess.php" method="post">

<label for="name">Name:</label><br>
<input type="text"id="name"name="name"><br>
<label for="dob">Date of Birth:</label><br>
<input type="date"id="dob"name="dob"><br>
<label for="address">Address:</label><br>
<input type="text"id="address"name="address"><br>
<label for="depo">Deposite:</label><br>
<input type="Amount"id="depo"name="depo"><br><br>
<input type="submit" name="create" value="add" class="btn btn-primary">
</form>

<p>if you click the "submt" button,
the form-data will be sent to a page called "/action_page.php".</p>
<?php include __DIR__ . '/includes/footer.php'; ?>
</center>

</body>

</html>