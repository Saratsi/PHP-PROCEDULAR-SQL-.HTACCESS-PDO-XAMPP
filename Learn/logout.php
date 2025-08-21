<?php

session_start();

session_destroy();
header("Location:/Learn/index.php");
exit();

?>