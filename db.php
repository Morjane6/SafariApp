<?php

$con = mysqli_connect("localhost","root","","Safari");
	if (mysqli_connect_errno()){
		echo "Failed to connect to MySQL: " . mysqli_connect_error();
		die();
		}
?>