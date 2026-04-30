<?php
include('db.php');

$qq="delete from add_area where city_id=".$_GET['c1'];
$res=mysql_query($qq);
if($res)
	
	{
		header('location:viewarea.php?msg=1');
	}
?>