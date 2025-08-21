<?php 
require_once '../config/db.php';
session_start();
if(!isset($_SESSION['user_id']))
{
	header("Location:/Learn/login.php");
	exit;
}

$sql = "SELECT * FROM books";
$stmt = $conn->prepare($sql);
$stmt->execute();
$books = $stmt->fetchAll();

$page_title = 'View Books Page';
include_once '../includes/header.php';

?>

	<div class="main">
		<h1>View Books Page</h1>
		<table>
			<tr>
				<td>Book id</td>
				<td>Book name</td>
				<td>Author</td>
				<?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
					<td>Edit</td>
					<td>Delete</td>
				<?php endif; ?>
			</tr>
			<?php foreach($books as $book): ?>
			<tr>
				<td><?php echo $book['book_id']; ?></td>
				<td><?php echo $book['book_name']; ?></td>
				<td><?php echo $book['author']; ?></td>
				<?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
				<td><a href="/Learn/books/update-book.php?book_id=<?php echo $book['book_id']; ?>">view</a></td>
				<td><a href="/Learn/books/delete-book.php?book_id=<?php echo $book['book_id']; ?>">click</a></td>
				<?php endif; ?>
			</tr>
			<?php endforeach; ?>
		</table>
	</div>

<?php include_once '../includes/footer.php'; ?>