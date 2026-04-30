<?php
	include('lib/dbconn.php');
	include('lib/dbselect.php');
	$dbconn->adminsession();
	
		//$uname=$_SESSION['uname'];
		 $sem_id = $_GET['sem_id'];
//		echo $courseid;
	//	include('lib/dbconn.php');
	//	include('lib/dbselect.php');
	//	$dbconn = new dbconn();
	//	$dbconn->dbconnection("localhost","root","","student");
		
	$sql="update classes set sub_desc='$_GET[sub_desc]' WHERE sem_id='$_GET[sem_id]'";
		
	if(!mysql_query($sql))
		{
	 		die('Error:'.mysql_error());
		}
	else
		{
		header('Location:viewclass.php?submit=1');
			//echo" 1 Record Updated ";
		//echo"<a href='viewsubject.php'> Goback </a>";
		}
mysql_close();


?>