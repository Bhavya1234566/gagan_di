<?php
	
	include('lib/dbconn.php');
	include('lib/dbselect.php');
	$username= $_POST['st_name'];
	$email=$_POST['email'];
	
	$dbconn->query("select st_name,email from student1 where st_name='$username' OR email='$email'");
	$row=$dbconn->fetchArray();
	
	if($row['st_name'])
		{
			header('location:forgetpassverf.php?st_name='.($row['st_name']).'&email='.($row['email']));		
		}
	else
		{
			header('location:userforgetpass.php?submit=1');
		}	
	mysql_close();	
?>	