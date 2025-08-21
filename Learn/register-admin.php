<?php

//In a real life senario this file gets deleted as soon as it is run and the administrator is successfully  registerd.


require_once 'config/db.php';
session_start();
$username = 'admin';
$password = '123456';
$email = 'admin@email.com';
$role ='admin';

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users(username,password,email,role) VALUES(:username,:password,:email,:role)");

$result = $stmt->execute([
	':username' => $username,
	':password' => $hashed_password,
	':email' => $email,
	':role' => $role
]);

if($result)
{
	echo 'Registration was successful';
}
else
{
	echo 'Registration was unsuccessful';
}

$page_title = 'Register Admin Page';
?>