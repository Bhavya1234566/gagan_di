<?php

class dbconn
{
	//private $host,$user,$pass,$db,$con,$result;
	function dbconnection($host,$user,$pass,$dbname)
	{
		$con=mysql_connect($host,$user,$pass);
		if($con)
		{
		mysql_select_db($dbname,$con) or die('Could Not Connect'.mysql_error());
		}
	}
	
/*	function connect()
	{
		$this->con=mysql_connect($this->host,$this->user,$this->pass) or die('Could not connect');
		if($this->con)
		{
			mysql_select_db($this->dbname) or die('db not found');
		}	
	}
*/	
	function query($query)
	{
		$this->result = mysql_query($query);	
	}
	
	function fetchArray()
	{
		return mysql_fetch_array($this->result);
	}
	
	function fetchObject()
	{
		return mysql_fetch_object($this->result);
	}
		
	function fetchRow()
	{
		return mysql_fetch_row($this->result);
	}
	
	
	function fetchArrayAll()
	{
		$result = array();
		while($row=mysql_fetch_array($this->result))
		{
			$result[]=$row;
		}
		return $result;
	}
	
	//date('Y-d-m');
	
	function adminsession()
	{
		 session_start();
			if(empty($_SESSION['uname']))
			{
				header('location:admin.php');
			}
	}
	
	function usersession()
	{
		session_start();
			if(empty($_SESSION['st_name']))
			{
				header('location:userlogin.php');
			}
	
	}	
	
}


?>