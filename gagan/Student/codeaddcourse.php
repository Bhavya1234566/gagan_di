<?php 
 	include('lib/dbconn.php');
	include('lib/dbselect.php');
	$dbconn->adminsession();
 
 	$course_id= $_POST['course_id'];
	$course=$_POST['course_name'];
	$desc=$_POST['course_desc'];
	//include('lib/dbconn.php');
	//include('lib/dbselect.php');
	//$dbconn = new dbconn();
	//$dbconn->dbconnection("localhost","root","","student");

	$sql="insert into course(course_id,course_name,course_desc) values('$_POST[course_id]','$_POST[course_name]','$_POST[course_desc]')";
	if(!mysql_query($sql))
	{
	 die('Error:'.mysql_error());
	}
	else
	{
	header('location:addCourse.php?submit=1');
	//echo" 1 Record Added ";
	//echo"<a href='addcourse.php'> Goback </a>";

	}
  mysql_close();	

?>
