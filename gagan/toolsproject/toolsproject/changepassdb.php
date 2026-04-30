<?php
	session_start();
	$id=$_SESSION['id'];
	$con=mysql_connect('localhost','root','');
	if(!$con)
	{
		die('could not connect'.mysql_error());
	}
	mysql_select_db("toolsproject",$con);
	
	$oldpass=$_POST['oldpass'];
	$newpass=$_POST['pass'];
	$cnewpass=$_POST['cpass'];
	$query1="select password from profile where email='$id'";
	$result1=mysql_query($query1);
	$row=mysql_fetch_array($result1);
	if($oldpass==$row['password'])
	{
		$query="update profile set password='$newpass',cpassword='$cnewpass' where email='$id' and password='$oldpass'";
		$result=mysql_query($query);
		if($result)
		{
			header('location:welcome.php?msg=3');
		}
	}
	else 
	{
		header('location:passchange.php?msg=2');
	}
?>
