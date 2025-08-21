<?php

$host = 'localhost:3308';
$username = 'root';
$password = '';
$dbname = 'codelearndb';

try
{
	$conn = new PDO("mysql:host=$host;dbname=$dbname",$username, $password);
	$conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
	//echo "Successfully Connected";
}

catch(PDOException $e)
{
	die("Error: " . $e->getMessage()); //h telia einai opos to + stin c# to komma stin python
}

?>