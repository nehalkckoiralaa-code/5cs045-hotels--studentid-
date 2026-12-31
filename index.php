 <?php
require 'connect.php';
?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Hotel</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
	<h1>Hotels</h1>
	<a href="add.php">Add hotels</a>
	<table border="1" >
		<tr>
			<td>hotel_id</td>
			<td>hotel_name</td>
			<td>price</td>
			<td>city_id</td>
			<td>Action</td>
		</tr>

		<?php

		$result = $pdo->query("Select * FROM exam_hotels ORDER BY hotel_id ASC");

		 while($exam_hotels = $result->fetch()) {
	      echo "<tr>";
	      echo "<td>" . $exam_hotels['hotel_id'] . "</td>";
	      echo "<td>" . htmlspecialchars($exam_hotels['hotel_name']) . "</td>";
	      echo "<td>" . $exam_hotels['price'] . "</td>";
	      echo "<td>" . $exam_hotels['city_id'] . "</td>";
	      echo "<td><a href = '" . $exam_hotels['hotel_id'] . "'>None</a></td>";
	      echo "</tr>";
	  }
	     ?>


	</table>
</body>
</html> 
