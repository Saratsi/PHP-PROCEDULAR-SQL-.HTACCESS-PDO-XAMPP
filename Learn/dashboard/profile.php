<?php 
require_once '../config/db.php';

session_start();

if(!isset($_SESSION['user_id']))
{
	header("Location:/Learn/login.php");
	exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM users WHERE id = :user_id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':user_id',$user_id);
$stmt->execute();
$user = $stmt->fetch();

$page_title = "Profile page";
include_once '../includes/header.php';  // me to ../ pame mia selida piso

?>
	<div class = "main">
		<h1>Profile Page</h1>
		<p>Hello <?php echo $_SESSION['username']; ?></p>
		<p>email : <?php echo $user['email']; ?></p>
		<a href="/Learn/logout.php">Logout</a>
	</div>
<?php include_once '../includes/footer.php'; ?>