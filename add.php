<?php
require 'connect.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
	$stmt = $pdo->prepare("INSERT INTO exam_hotels(hotel_name, price, city_id) VALUES (:hotel_name, :price, :city_id)");
	$stmt->execute([
		'hotel_name' => $_POST['hotel_name'],
		'price' => $_POST['price'],
		'city_id' => $_POST['city_id']
	]);

	header('location: index.php');
	exit();
}
?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Add hotel</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
	<h1>Add hotel</h1>
	<form method="post">
		Hotel_name : <input type="text" name="hotel_name" required>
		price : <input type="number" name="price" required>
		City_Id : <input type="number" name="city_id" required>
		<button type="submit">Save</button>
	</form>

	<a href="index.php">Back</a>
</body>
</html>