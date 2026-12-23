<?php
require __DIR__ . '/config.php';

try{
	$conn = new PDO("mysql:host=$servername;dbname=$db", $user, $pass);
	$conn = setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	//$conn = new PDO($user, $pass, $dsn);

} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
     // a safe message
}

