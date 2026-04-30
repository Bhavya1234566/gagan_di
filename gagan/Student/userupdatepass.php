<?php
	include('lib/dbconn.php');
	include('lib/dbselect.php');
	$dbconn->usersession();
	
	
	$uname=$_SESSION['st_name'];		
	$pass=$_REQUEST['password'];
	echo $pass;
	$npass=$_REQUEST['npassword'];
	$cpass=$_REQUEST['cpassword'];
	
	//include('lib/dbconn.php');
	//include('lib/dbselect.php');
	
	$dbconn->query("select * from student1 where st_name='$uname'");
	$row=$dbconn->fetchArray();
	//print_r($row);		
	
	//$row=dbconn->fetchArray();
	//if($pass!=$_SESSION['password'])
	
	if($pass!= $row['password'])
	{
		echo" You Enter an incorrect password";
		die;
	}
	if($npass==$cpass)
	{
		$sql="update student1 set password='$npass' where st_name='$uname'";
			if(!mysql_query($sql))
			{
				die('Error:'.mysql_error());
			}
			else
			{
				echo" Congrats Password is change ";
				header('location:changepass.php?reg_no='.$row['reg_no'].'');
				//echo"<a href=userlogin.php> Login Again </a>";
			}
	}
	else
	{
		echo" New password and Confirm Password must b same ";
		echo"<a href=changepass.php> Retry </a>";
	
	}
	mysql_close();
?>