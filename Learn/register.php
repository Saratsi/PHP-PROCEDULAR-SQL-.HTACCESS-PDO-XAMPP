<?php 
require_once 'config/db.php';
session_start();
$errorMessage = '';
$successMessage = '';
if($_SERVER['REQUEST_METHOD'] === 'POST')
{
	$username = trim($_POST['username']);
	$password = trim($_POST['password']);
	$email = trim($_POST['email']);
	$role = 'customer';

	$sqlExistUsername= "SELECT count(*) FROM users WHERE username = :username";
	$stmtExistUsername = $conn->prepare($sqlExistUsername);
	$stmtExistUsername->bindParam(':username',$username);
	$stmtExistUsername->execute();
	$usernameExist = $stmtExistUsername->fetchColumn();

	$sqlExistEmail= "SELECT count(*) FROM users WHERE email = :email";
	$stmtExistEmail = $conn->prepare($sqlExistEmail);
	$stmtExistEmail->bindParam(':email',$email);
	$stmtExistEmail->execute();
	$emailExist = $stmtExistEmail->fetchColumn();

	if($usernameExist > 0) 
	{
		$errorMessage = 'This username already exists';
		$_SESSION['errorMessage'] = $errorMessage;
	}
	elseif($emailExist > 0)
	{
		$errorMessage = 'This email already exists';
		$_SESSION['errorMessage'] = $errorMessage;
	}
	else
	{
		if(empty($username))
		{
			$errorMessage = 'The username must be filled!';
			$_SESSION['errorMessage'] = $errorMessage;
		}
		elseif(empty($password))
		{
			$errorMessage = 'The password must be filled!';
			$_SESSION['errorMessage'] = $errorMessage;
		}
		elseif(empty($email))
		{
			$errorMessage = 'The email must be filled!';
			$_SESSION['errorMessage'] = $errorMessage;
		}
		elseif(!filter_var($email,FILTER_VALIDATE_EMAIL))//checks if the email is a valid email.
		{
			$errorMessage = 'The email is not valid!';
			$_SESSION['errorMessage'] = $errorMessage;
		}
		else
		{
			$hashed_password = password_hash($password, PASSWORD_DEFAULT); //shows the password in *****

			$stmt = $conn->prepare("INSERT INTO users(username,password,email,role) VALUES(:username, :password, :email, :role)");
			$result = $stmt->execute([
			':username' => $username,
			':password' => $hashed_password,                 //other method than bindParam
			':email' => $email,
			':role' => $role
			]);

			if($result)
			{
				$successMessage = 'Registration was successfull!';
				$_SESSION['successMessage'] = $successMessage;
				header("Location:/Learn/register.php");
				exit;
			}
			else
			{
				$errorMessage = 'Something went wrong';
				$_SESSION['errorMessage'] = $errorMessage;
				header("Location/Learn/register.php");
				exit;
			}
		}
	}
}
$page_title = "Register page";
include_once 'includes/header.php'; 
?>
	<div class = "main">
		<h1>Register Page</h1>
	</div>
	<form action="/Learn/register.php" method="post">
		<label for="">Username</label>
		<input type="text" name="username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"><br>
		<label for="">Password</label>
		<input type="password" name="password" value="<?php echo isset($_POST['password']) ? htmlspecialchars($_POST['password']) : ''; ?>"><br>
		<label for="">Email</label>
		<input type="text" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"><br>
		<input type="submit">
	</form>
	<?php include_once 'messages.php'; ?>
<?php include_once 'includes/footer.php'; ?>