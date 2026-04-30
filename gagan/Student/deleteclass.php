<?php
	include('lib/dbconn.php');
	include('lib/dbselect.php');
	$dbconn->adminsession();
	//	$uname=$_SESSION['uname'];
		$sem_id = $_GET['sem_id'];
	//	include('lib/dbconn.php');
	//	include('lib/dbselect.php');
	//$dbconn = new dbconn();
	//$dbconn->dbconnection("localhost","root","","student");
		$result=mysql_query("delete from classes where sem_id='".$sem_id."'");
		
		//if(!mysql_query($result))
		//{
	 		//die('Error:'.mysql_error());
		//}
		//else
		//{
		header('Location:viewclass.php?submit=1');
			//echo" 1 Record Updated ";
		//echo"<a href='viewsubject.php'> Goback </a>";
		//}
				
	mysql_close();	
		
		
?>