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

$errorMessage = '';
$successMessage = '';
$page_title = "Insert Books Page";
include_once '../includes/header.php';  // me to ../ pame mia selida piso

if($_SERVER['REQUEST_METHOD'] === 'POST')
{
	$book_name = trim($_POST['book_name']); //trim removes spaces
	$author = trim($_POST['author']);

	if(empty($book_name))
	{
		$errorMessage = 'The book_name must be filled!';
		$_SESSION['errorMessage'] = $errorMessage;
	}
	elseif(empty($author))
	{
		$errorMessage = 'The author must be filled!';
		$_SESSION["errorMessage"] = $errorMessage;
	}
	else
	{
		$sql = "INSERT INTO books(book_name,author) VALUES (:book_name,:author)";
		$stmt = $conn->prepare($sql);
		$stmt->bindParam(':book_name',$book_name);
		$stmt->bindParam(':author',$author);
		if($stmt->execute())
		{
			$successMessage = 'The values were successfully installed';
			$_SESSION['successMessage'] = $successMessage;
			header("Location: /Learn/books/insert-books.php");
			exit;
		}
		else
		{
			$errorMessage = 'Something went wrong';
			$_SESSION['errorMessage'] = $errorMessage;
			header("Location: /Learn/books/insert-books.php");
			exit;
		}
	}
}

?>
	<div class = "main">
		<h1>Insert Books Page</h1>
	</div>
	<?php include_once '../messages.php'; ?>
	<form action="/Learn/books/insert-books.php" method="post">
		<label for="">Book name:</label>
		<input type="text" name = "book_name" value ="<?php echo isset($_POST['book_name']) ? htmlspecialchars($_POST['book_name']) : ''; ?>"><br>
		<label for="">Author:</label>
		<input type="text" name= "author" value ="<?php echo isset($_POST['author']) ? htmlspecialchars($_POST['author']) : ''; ?>"><br>
		<input type="submit">
	</form>
<?php include_once '../includes/footer.php'; ?>