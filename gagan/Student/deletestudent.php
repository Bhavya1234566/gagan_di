<?php
	include('lib/dbconn.php');
	include('lib/dbselect.php');
	$dbconn->adminsession();
	
	//	$uname=$_SESSION['uname'];
		$reg_no = $_GET['reg_no'];
	//	include('lib/dbconn.php');
	//	include('lib/dbselect.php');
	//	$dbconn = new dbconn();
	//	$dbconn->dbconnection("localhost","root","","student");
		$result=mysql_query("delete from student1 where reg_no=".$_GET['reg_no']);
		
		//if(!mysql_query($result))
		//{
	 		//die('Error:'.mysql_error());
		//}
		//else
		//{
		header('Location:viewstudent.php?submit=1');
			//echo" 1 Record Updated ";
		//echo"<a href='viewsubject.php'> Goback </a>";
		//}
		
	mysql_close();	
		
		
?>