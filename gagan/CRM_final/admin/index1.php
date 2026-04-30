<?php
$na=$_POST['na'];
$pa=$_POST['pa'];
if($na=="admin" && $pa=="admin")
{
	
header('location:welcome.php');
}
else
{
	header('location:index.php');
}

?>