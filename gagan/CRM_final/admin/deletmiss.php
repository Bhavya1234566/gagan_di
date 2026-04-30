<?php
include('db.php');

$qq="delete from missing where miss_id=".$_GET['c12'];
$res=mysql_query($qq);
if($res)
	
	{
		header('location:view_citizen.php?msg=1');
	}
?>