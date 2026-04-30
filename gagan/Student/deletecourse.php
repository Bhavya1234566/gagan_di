<?php
	include('lib/dbconn.php');
	include('lib/dbselect.php');
	$dbconn->adminsession();
	
//		$uname=$_SESSION['uname'];
		$course_id = $_GET['course_id'];
	//	include('lib/dbconn.php');
	//	include('lib/dbselect.php');
//		$dbconn = new dbconn();
//		$dbconn->dbconnection("localhost","root","","student");
		//$result=mysql_query("delete from course where course_id=".$_GET['course_id']);
		$result=mysql_query("delete from course where course_id='".$course_id."'");
		//if(!mysql_query($result))
		//{
	 		//die('Error:'.mysql_error());
		//}
		//else
		//{
		header('Location:viewcourse.php?submit=1');
			//echo" 1 Record Updated ";
		//echo"<a href='viewsubject.php'> Goback </a>";
		//}		
	mysql_close();			
?>