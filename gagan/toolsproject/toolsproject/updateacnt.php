<?php
	session_start();
	$con=mysql_connect('localhost','root','');
	if(!$con)
	{
		die('could not connect'.mssql_error());
	}
	mysql_select_db("toolsproject",$con);
	$id=$_SESSION['id'];
	$fname=$_POST['fname'];
	$lname=$_POST['lname'];
	$gen=$_POST['gen'];
	$phn=$_POST['mno'];
	$adrs=$_POST['adrs'];
	$city=$_POST['city'];
	$state=$_POST['state'];
	$cntry=$_POST['cntry'];
	$alt_email=$_POST['altmail'];

	$query="update profile set fname='$fname',lname='$lname',gender='$gen',phn_no='$phn',address='$adrs',city='$city',state='$state',country='$cntry',alt_email='$alt_email' where email='$id'";
	
	$result=mysql_query($query);
	if($result)
	{
		header('location:myaccount.php?msg=4');
	}
?>
