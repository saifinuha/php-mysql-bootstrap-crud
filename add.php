<?php session_start(); ?>

<?php
if(!isset($_SESSION['valid'])) {
	header('Location: login.php');
    exit;
}
?>

<html>
<head>
	<title>Add Data</title>
	<link href="style.css" rel="stylesheet" type="text/css">
</head>

<body>
	<div class="container">
		<div id="header">Tambah Data</div>
		<nav>
			<a href="index.php">Home</a>
			<a href="logout.php">Logout</a>
		</nav>

<?php
//including the database connection file
include_once("connection.php");

if(isset($_POST['add_product'])) {
    $name = mysqli_real_escape_string($mysqli, trim($_POST['name']));
    $qty = mysqli_real_escape_string($mysqli, trim($_POST['qty']));
    $price = mysqli_real_escape_string($mysqli, trim($_POST['price']));
    $loginId = $_SESSION['id'];
    $errors = [];

    if($name === "") {
        $errors[] = 'Name field is empty.';
    }
    if($qty === "") {
        $errors[] = 'Quantity field is empty.';
    }
    if($price === "") {
        $errors[] = 'Price field is empty.';
    }

    if(!empty($errors)) {
        echo '<div class="form-row" style="color:#dc2626;">';
        foreach($errors as $error) {
            echo '<p>' . htmlspecialchars($error) . '</p>';
        }
        echo '<p><a href="add.html" class="btn">Go Back</a></p>';
        echo '</div>';
    } else {
        $result = mysqli_query($mysqli, "INSERT INTO products(name, qty, price, user_id) VALUES('$name','$qty','$price', '$loginId')");
		header('Location: index.php');
    }
	}
?>

		<div id="footer">&copy; Simple CRUD</div>
	</div>
</body>
</html>
