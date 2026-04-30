<?php
	include('lib/dbconn.php');
	include('lib/dbselect.php');
	$dbconn->adminsession();
		//$uname=$_SESSION['uname'];
		$sub_code = $_GET['sub_code'];
		//include('lib/dbconn.php');
		//include('lib/dbselect.php');
//		$dbconn = new dbconn();
//		$dbconn->dbconnection("localhost","root","","student");
		$result=mysql_query("delete from subject where sub_code ='".$sub_code."'");
		
		//if(mysql_query($result))
		//{
	 		header('Location:viewsubject.php?submit=1');
			
		//}
		//else
		//{
			//die('Error:'.mysql_error());
			//echo" 1 Record Updated ";
		//echo"<a href='viewsubject.php'> Goback </a>";
		//}
	mysql_close();		
?>