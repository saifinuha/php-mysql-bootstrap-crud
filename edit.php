<?php session_start(); ?>

<?php
if(!isset($_SESSION['valid'])) {
	header('Location: login.php');
}
?>

<?php
// including the database connection file
include_once("connection.php");

if(isset($_POST['update']))
{	
	$id = $_POST['id'];
	
	$name = $_POST['name'];
	$qty = $_POST['qty'];
	$price = $_POST['price'];	
	
	// checking empty fields
	if(empty($name) || empty($qty) || empty($price)) {
				
		if(empty($name)) {
			echo "<font color='red'>Name field is empty.</font><br/>";
		}
		
		if(empty($qty)) {
			echo "<font color='red'>Quantity field is empty.</font><br/>";
		}
		
		if(empty($price)) {
			echo "<font color='red'>Price field is empty.</font><br/>";
		}		
	} else {	
		//updating the table
		$result = mysqli_query($mysqli, "UPDATE products SET name='$name', qty='$qty', price='$price' WHERE id=$id");
		
		//redirectig to the display page. In our case, it is index.php
		header("Location: index.php");
	}
}
?>
<?php
//getting id from url
$id = $_GET['id'];

//selecting data associated with this particular id
$result = mysqli_query($mysqli, "SELECT * FROM products WHERE id=$id");

while($res = mysqli_fetch_array($result))
{
	$name = $res['name'];
	$qty = $res['qty'];
	$price = $res['price'];
}
?>
<html>
<head>
	<title>Edit Data</title>
	<link href="style.css" rel="stylesheet" type="text/css">
</head>

<body>
	<div class="container">
		<div id="header">Edit Data</div>
		<nav>
			<a href="index.php">Home</a>
			<a href="logout.php">Logout</a>
		</nav>

		<form name="form1" method="post" action="edit.php">
			<div class="form-row">
				<label>Name</label>
				<input type="text" name="name" value="<?php echo htmlspecialchars($name);?>">
			</div>
			<div class="form-row">
				<label>Quantity</label>
				<input type="text" name="qty" value="<?php echo htmlspecialchars($qty);?>">
			</div>
			<div class="form-row">
				<label>Price</label>
				<input type="text" name="price" value="<?php echo htmlspecialchars($price);?>">
			</div>
			<div class="form-row">
				<input type="hidden" name="id" value="<?php echo htmlspecialchars($_GET['id']);?>">
				<input class="btn" type="submit" name="update" value="Update">
			</div>
		</form>

		<div id="footer">&copy; Simple CRUD</div>
	</div>
</body>
</html>
