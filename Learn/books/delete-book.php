<?php

require_once '../config/db.php';
session_start();
if(!isset($_SESSION['user_id']))
{
	header("Location:/Learn/login.php");
	exit;
}

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin')
{
	header("Location:/Learn/dashboard/profile.php");
	exit;
}

if(isset($_GET['book_id'])) //To get the book_id from the URL
{
	$book_id = $_GET['book_id'];

	$sql = "DELETE FROM books WHERE book_id = :book_id";
	$stmt = $conn->prepare($sql);
	$stmt->bindParam(':book_id',book_id);
	$stmt->execute();
	header("Location:/Learn/books/view-books.php");
	exit;
}


?>