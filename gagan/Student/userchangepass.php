<?php
	
	include('lib/dbconn.php');
	include('lib/dbselect.php');
	//$dbconn->adminsession();
	
	
	$uname=$_REQUEST['st_name'];
	$email=$_REQUEST['email'];		
	$npass=$_REQUEST['npassword'];
	$cpass=$_REQUEST['cpassword'];
	
	//include('lib/dbconn.php');
	//include('lib/dbselect.php');
	
	$dbconn->query("select * from student1 where st_name='$uname' OR email='$email'");
	$row=$dbconn->fetchArray();
	//print_r($row);		
	
	//$row=dbconn->fetchArray();
	//if($pass!=$_SESSION['password'])
	
	/*
	if($pass!= $row['password'])
	{
		echo" You Enter an incorrect password";
		die;
	}
	*/
	if($npass==$cpass)
	{
		$sql="update student1 set password='$npass' where st_name='$uname' or email='$email'";
			if(!mysql_query($sql))
			{
				die('Error:'.mysql_error());
			}
			else
			{
				echo" Congrats Password is change ";
				header('location:userlogin.php?submit=1');
				//echo"<a href=userlogin.php> Login Again </a>";
			}
	}
	else
	{
		echo"  ";
		header('location:forgetpassverf.php?submit=1 &st_name='.($row['st_name']).'&email='.($row['email']));	
	
	}
	mysql_close();
?>