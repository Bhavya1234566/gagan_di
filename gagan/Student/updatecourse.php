<?php
	session_start();
	if(empty($_SESSION['uname']))
	{
		header('location:admin.php');
	}
		 $courseid = $_GET['course_id'];
//		echo $courseid;
		include('lib/dbconn.php');
		include('lib/dbselect.php');
		
		//$dbconn = new dbconn();
		//$dbconn->dbconnection("localhost","root","","student");
		
	$sql="update course set course_desc='$_GET[course_desc]' WHERE course_id='$_GET[course_id]'";
		
	if(!mysql_query($sql))
		{
	 		die('Error:'.mysql_error());
		}
	else
		{
		header('Location:viewcourse.php?submit=1');
			//echo" 1 Record Updated ";
		//echo"<a href='viewcourse.php'> Goback </a>";
		}
mysql_close();


?>