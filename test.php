<?php
require "connect.php";

$sql = "SELECT * FROM exam_books";
// Execute the SQL query
$result = $conn->query($sql);

?>