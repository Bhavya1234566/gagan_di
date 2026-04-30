<?php	

	 session_start();
	$uname=$_REQUEST['uname'];
	$pass=$_REQUEST['pass'];
	
	include('lib/dbconn.php');
	include('lib/dbselect.php');
	//$dbconn = new dbconn();
	//$dbconn->dbconnection("localhost","root","","student");
	
	$result=mysql_query("select * from login where uname='$uname' and pass='$pass'");
	$row = mysql_fetch_array($result);
	
	if(!$row['uname'])
		{
			header('Location:admin.php?submit=1');
			
		}

//	
//	$count=0;
//	while($row = mysql_fetch_array($result))
//	{
//		$count=1;
//	}
	
//	if($count==1)
//	{ 	 
	
	//$_SESSION['st_name']=$uname;	
	
	else
	{
	 $_SESSION['uname']=$uname;
	 header('Location:adminlogin.php?uname='.($row['uname']));
	}
//	else
//	{
//		header('Location:admin.php?submit=1');		
//	} 
//	mysql_close();
?>	