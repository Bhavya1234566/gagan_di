<?php
	$con=mysql_connect('localhost','root','');
	if(!$con)
	{
		die('could not connect'.mssql_error());
	}
	mysql_select_db("toolsproject",$con);
	$email=$_POST['uname'];
	
	$pass=$_POST['pass'];
	$cpass=$_POST['cpass'];
	$fname=$_POST['fname'];
	$lname=$_POST['lname'];
	$gen=$_POST['gen'];
	$phn=$_POST['mno'];
	$adrs=$_POST['adrs'];
	$city=$_POST['city'];
	$state=$_POST['state'];
	$cntry=$_POST['cntry'];
	$que=$_POST['sque'];
	$ans=$_POST['ans'];
	$alt_email=$_POST['altmail'];
	$query="insert into profile values('$email','$pass','$cpass','$fname','$lname','$gen','$phn','$adrs','$city','$state','$cntry','$que','$ans','$alt_email')";
	$result=mysql_query($query);
	if($result)
	{
		header('location:login.php');
	}
	
?>
