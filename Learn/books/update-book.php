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
$page_title = 'Update Books Page';

include_once '../includes/header.php';

if(isset($_GET['book_id'])) //To get the book_id from the URL
{
	$book_id = $_GET['book_id'];

	$sql = "SELECT * FROM books WHERE book_id = :book_id";
	$stmt = $conn->prepare($sql);
	$stmt->bindParam(':book_id',$book_id);
	$stmt->execute();
	$book = $stmt->fetch();
}

if($_SERVER['REQUEST_METHOD'] === 'POST')
{
	$book_name = trim($_POST['book_name']);
	$author = trim($_POST['author']);

	if(empty($book_name))
	{
		$errorMessage = 'The book_name must be filled!';
		$_SESSION['errorMessage'] = $errorMessage;
	}
	elseif(empty($author))
	{
		$errorMessage = 'The author must be filled!';
		$_SESSION['errorMessage'] = $errorMessage;
	}
	else
	{
		$sql = "UPDATE books SET book_name = :book_name,author = :author WHERE book_id = :book_id";
		$stmt = $conn->prepare($sql);
		$stmt->bindParam(':book_id',$book_id);
		$stmt->bindParam(':book_name',$book_name);
		$stmt->bindParam(':author',$author);
		if($stmt->execute())
		{
			$successMessage = 'The values where successfully changed!';
			$_SESSION['successMessage'] = $successMessage;
			header("Location: /Learn/books/update-book.php?book_id=$book_id");
			exit;
		}
		else
		{
			$errorMessage = 'Something went wrong!';
			$_SESSION['errorMessage'] = $errorMessage;
			header("Location: /Learn/books/update-book.php?book_id=$book_id");
			exit;
		}
	}
}

?>

	<div class="main">
		<h1>Update Books Page</h1>
	</div>
	<?php include_once '../messages.php'; ?>
	<form action="/Learn/books/update-book.php?book_id=<?php echo $book_id; ?>" method="post">
		<label for="">Book name:</label>
		<input type="text" name = "book_name" value="<?php echo $book['book_name']; ?>"><br>
		<label for="">Author:</label>
		<input type="text" name= "author" value="<?php echo $book['author']; ?>"><br> 
		<input type="submit">
	</form>

<?php include_once '../includes/footer.php'; ?>