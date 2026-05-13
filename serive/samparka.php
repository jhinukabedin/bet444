<?php
	$conn = mysqli_connect('localhost', 'bet444', 'bet444', 'bet444');
	
	if (!$conn) {
		echo "Error: " . mysqli_connect_error();
		exit();
	}
	
	date_default_timezone_set("Asia/Kolkata"); 
?>