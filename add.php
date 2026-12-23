<?php
require "connect.php";

if (_SERVER["REQUEST_METHOD" == "POST"]){
	$SQL = "INSERT INTO exam_books(title, pages) VALUES (?,?)";

	$result = $conn->query($sql);

	echo $result;
}

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Mock Test</title>
</head>
<body>
	<form action="index.php">
	  <label for="title">Title:</label><br>
	  <input type="text" id="title" name="title"><br>
	  <label for="pages">Pages:</label><br>
	  <input type="text" id="pages" name="pages"><br><br>
	  <input type="submit" value="submit"> 	

</body>
</html>