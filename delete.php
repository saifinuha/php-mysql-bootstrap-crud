<?php session_start(); ?>

<?php
if(!isset($_SESSION['valid'])) {
	header('Location: login.php');
}
?>

<?php
//including the database connection file
include("connection.php");

//getting cat and id of the data from url
$cat = $_GET['cat'];
$id = $_GET['id'];

//generate sql
$sql = "DELETE FROM $cat WHERE id=$id";
if($_SESSION['role'] == 'user'){
	if($cat == 'products'){
		$sql .= " AND user_id=$_SESSION[id]";
	}
	else{
		$sql = "";
	}
}

//deleting the row from table
$result=mysqli_query($mysqli, $sql);

//redirecting to the display page (index.php in our case)
header("Location:index.php");
?>

