<?php
include('db.php');

$qq="delete from add_city where city_id=".$_GET['c1'];
$res=mysql_query($qq);
if($res)
	
	{
		header('location:viewcity.php?msg=1');
	}
?>