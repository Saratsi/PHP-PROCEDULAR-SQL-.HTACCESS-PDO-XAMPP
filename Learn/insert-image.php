<?php 
require_once 'config/db.php';
session_start();
$errorMessage = '';
$successMessage = '';

if($_SERVER['REQUEST_METHOD'] === 'POST')
{
	if(!isset($_FILES['image_name']) || $_FILES['image_name']['error'] !==UPLOAD_ERR_OK)
	{
		$errorMessage = 'The photo is not valid';
		$_SESSION['errorMessage'] = $errorMessage;
	}

	$image_name = $_FILES['image_name']['name']; //image1.jpg
	$tmp_name = $_FILES['image_name']['tmp_name']; //temp/image1.jpg
	$sku = $_POST['sku'];

	$sqlExist= "SELECT count(*) FROM images WHERE sku = :sku";
	$stmtExist = $conn->prepare($sqlExist);
	$stmtExist->bindParam(':sku',$sku);
	$stmtExist->execute();
	$skuExist = $stmtExist->fetchColumn(); //holding the sku column

	if($skuExist > 0) //Shows an error if sku doesn't exist
	{
		$errorMessage = 'This sku already exists';
		$_SESSION['errorMessage'] = $errorMessage;
	}
	else
	{
		$uploadDir = "uploads/$sku";

		if(!is_dir($uploadDir)) //if the folder doesnt exist create it
		{
			mkdir($uploadDir,0777,true);
		}

		$filepath = "$uploadDir/$image_name";

		if(move_uploaded_file($tmp_name,$filepath))
		{
			$sql = "INSERT INTO images(image_name,sku) VALUES(:image_name,:sku)";
			$stmt = $conn->prepare($sql);
			$stmt->bindParam(':image_name',$filepath);
			$stmt->bindParam(':sku',$sku);
			if($stmt->execute())
			{
				$successMessage = 'The image was successfully uploaded';
				$_SESSION['successMessage'] = $successMessage;
				header("Loacation:/Learn/insert-image.php");
				exit;
			}

		}
	}
}

$sql = "SELECT * FROM images";
$stmt = $conn->prepare($sql);
$stmt->execute();
$images = $stmt->fetchAll();

$page_title = "Insert Image page";
include_once 'includes/header.php'; 

?>
	<div class = "main">
		<h1>Insert Image Page</h1>
	</div>
	<?php include_once 'messages.php'; ?>
	<form action="/Learn/insert-image.php" method="post" enctype="multipart/form-data">
		<label for="">Upload image:</label>
		<input type="file" name="image_name"><br>
		<label for="">sku:</label>
		<input type="text" name="sku"><br>
		<input type="submit">
	</form>
	<hr>
	<br>
	<table>
		<tr>
			<td>Image id</td>
			<td>Image name</td>
			<td>sku</td>
		</tr>
		<?php foreach($images as $image) : ?>
			<tr>
				<td><?php echo $image['image_id']; ?></td>
				<td><img src="/Learn/<?php echo $image['image_name']; ?>" alt=""</td>
				<td><?php echo $image['sku']; ?></td>
			</tr>
		<?php endforeach; ?>
	</table>

<?php include_once 'includes/footer.php'; ?>