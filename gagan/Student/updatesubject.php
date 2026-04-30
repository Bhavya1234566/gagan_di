<?php
	session_start();
	if(empty($_SESSION['uname']))
	{
		header('location:admin.php');
	}
	//$uname=$_SESSION['uname'];
		 $sem_id = $_GET['sem_id'];
	//	echo $sem_id;
		$sub_code = $_GET['sub_code'];
	//	echo $sub_code;
		$sb_desc = $_GET['sb_desc'];
	//	echo $sb_desc;
		
		include('lib/dbconn.php');
		include('lib/dbselect.php');
		
		//$dbconn = new dbconn();
		//$dbconn->dbconnection("localhost","root","","student");
		
	 $sql="update subject set sb_desc='$_GET[sb_desc]' WHERE sub_code='$_GET[sub_code]'";
		
	if(!mysql_query($sql))
		{
	 		die('Error:'.mysql_error());
		}
	else
		{
		header('Location:viewsubject.php?submit=1');
			//echo" 1 Record Updated ";
		//echo"<a href='viewsubject.php'> Goback </a>";
		}
mysql_close();


?>