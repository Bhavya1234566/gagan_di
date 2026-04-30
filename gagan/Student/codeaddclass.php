<?php 
	include('lib/dbconn.php');
	include('lib/dbselect.php');
	$dbconn->adminsession();
	
 	$course=$_POST['course_id'];	
 	$class=$_POST['sem_id'];
	$desc=$_POST['sub_desc'];
	//include('lib/dbconn.php');
	//include('lib/dbselect.php');
	//$dbconn = new dbconn();
	//$dbconn->dbconnection("localhost","root","","student");

	 $sql = "insert into classes(course_id,sem_id,sub_desc) values ('$_POST[course_id]','$_POST[sem_id]','$_POST[sub_desc]')";
	
	//$sql="insert into course(course_id,course_desc) values('$_POST[course_id]','$_POST[course_desc]')";
	if(!mysql_query($sql))
	{
	 die('Error:'.mysql_error());
	}
	else
	{
	header('location:addclass.php?submit=1');
	//echo" 1 Record Added ";
	//echo"<a href='addclass.php'> Goback </a>";
	}
  mysql_close();	

?>
