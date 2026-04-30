<?php
session_start();
	$con=mysql_connect('localhost','root','');
	if(!$con)
	{
		die('could not connect'.mssql_error());
	}
	mysql_select_db("toolsproject",$con);
	$username=$_POST['uname'];
	$password=$_POST['pass'];
	
	$q="select * from admin where username='$username' and password='$password'";
	$r=mysql_query($q);
	$n=mysql_num_rows($r);
	$query="select email,password,fname from profile where email='$username' and password='$password'";
	$result=mysql_query($query);
	$num=mysql_num_rows($result);
	if($username=="Administration" && $password=="service")
	{
		$_SESSION['id']="0";
		$_SESSION['name']=$username;
		header('location:admin/home.php');
	}
	elseif($n>0)
	{
		$row=mysql_fetch_array($r);
		$_SESSION['id']=$row['username'];
		$_SESSION['name']=$row['username'];
		header('location:admin/home.php');
	}
	elseif($num>0)
	{
		$ro=mysql_fetch_array($result);
		$_SESSION['id']=$ro['email'];
		$_SESSION['name']=$ro['fname'];
		header('location:welcome.php');
	}
	else
	{
		header('location:login.php?msg=1');
	}
	
?>