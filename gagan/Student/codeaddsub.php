<?php 
 include('lib/dbconn.php');
	include('lib/dbselect.php');
	$dbconn->adminsession();
		
 	$course=$_POST['sem_id'];	
 	$class=$_POST['sub_code'];
	$desc=$_POST['sb_desc'];
	
	
	//include('lib/dbconn.php');
	//include('lib/dbselect.php');
	//$dbconn = new dbconn();
	//$dbconn->dbconnection("localhost","root","","student");

	$sql = "insert into subject(sem_id,sub_code,sb_desc,course) values ('$_POST[sem_id]','$_POST[sub_code]','$_POST[sb_desc]','$_POST[course_id]')";
	
	//$sql="insert into course(course_id,course_desc) values('$_POST[course_id]','$_POST[course_desc]')";
	if(!mysql_query($sql))
	{
	 die('Error:'.mysql_error());
	}
	else
	{
	header('Location:addsub.php?submit=1');
	//echo" 1 Record Added ";
	//echo"<a href='addsub.php'> Goback </a>";
	}
  mysql_close();	

?>
