<!DOCKTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width,initial-scale = 1.0">
	<link rel="stylesheet" href="/Learn/css/style.css?v=1">
	<title><?php echo isset($page_title) ? $page_title : "Default Title";//isset vlepei ama einai kati katoxiromeno ?></title> 
</head>
<body>
	<div class ="header">
		<h2>Welcome to my site</h2>
	</div>
	<div class ="nav">
		<a href="/Learn/index">Home</a>
		<a href="/Learn/about">About</a>
		<a href="/Learn/contact">Contact</a>
		<?php if(!isset($_SESSION['user_id'])) : ?>
			<a href="/Learn/register">Register</a>
		    <a href="/Learn/login">Login</a>
		<?php else: ?>
			<a href="/Learn/dashboard/profile">Profile</a>
			<?php if($_SESSION['role'] === 'admin'): ?>
				<a href="/Learn/books/insert-books">Insert Books</a>
			<?php endif; ?>
			<a href="/Learn/books/view-books">View Books</a>
			<a href="/Learn/insert-image">Insert Image</a>
		<?php endif; ?>
	
	</div>