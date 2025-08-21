<?php

require_once 'config/db.php';
session_start();
$errorMessage = '';

if($_SERVER['REQUEST_METHOD'] === 'POST')
{
	$username_or_email = $_POST['username_or_email'];
	$password = $_POST['password'];

	if(empty($username_or_email)  || empty($password))
	{
		$errorMessage = 'Every label must be filled!';
		$_SESSION['errorMessage'] = $errorMessage;
	}
	else
	{
		$stmt = $conn->prepare("SELECT id,email,username,password,role FROM users
								WHERE username = :username_or_email OR email = :username_or_email");
		$stmt->execute([':username_or_email' => $username_or_email]);
		$user = $stmt->fetch();

		if($user && password_verify($password,$user['password']))
		{
			$_SESSION['user_id'] = $user['id'];
			$_SESSION['username'] = $user['username'];
			$_SESSION['role'] = $user['role'];

			header("Location:/Learn/dashboard/profile.php");
			exit;
		}
		else
		{
			$errorMessage = 'Username-email or password is not correct plz try again!';
			$_SESSION['errorMessage'] = $errorMessage;
		}
	}
}


$page_title = 'Login Page';
include_once 'includes/header.php'

?>
	<div class"main">
		<h1>Login Page<h1>
	</div>
	<?php include_once 'messages.php'; ?>
	<?php if(!isset($_SESSION['user_id'])) : ?>
		<form action="/LEARN/login.php" method="post">
			<label for="">Username or Email</label>
			<input type="text" name="username_or_email" value="<?php echo isset($_POST['username_or_email']) ? htmlspecialchars($_POST['username_or_email']) : ''; ?>"><br>
			<label for="">Password</label>
			<input type="password" name="password" value="<?php echo isset($_POST['password']) ? htmlspecialchars($_POST['password']) : ''; ?>"><br>
			<input type="submit">
		</form>
	<?php else: ?>
		<p>'You are already loged in'</p>
	<?php endif; ?>
<?php include_once 'includes/footer.php'; ?>