    <div>
		<?php if(isset($_SESSION['errorMessage'])) : ?>
			<p style = color:red;><?php echo $_SESSION['errorMessage'];?></p>
			<?php unset($_SESSION['errorMessage']);?>
		<?php endif; ?>
	</div>
	<div>
		<?php if(isset($_SESSION['successMessage'])) : ?>
			<p style = color:green;><?php echo $_SESSION['successMessage'];?></p>
			<?php unset($_SESSION['successMessage']);?>
		<?php endif; ?>
	</div>