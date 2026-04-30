<?php
	session_start();
	$uname=$_REQUEST['st_name'];
	$pass=$_REQUEST['password'];
    include('lib/dbconn.php');
	include('lib/dbselect.php');
	
	$dbconn->query("select * from student1 where st_name='$uname' and password='$pass' and status='active'");
	$row=$dbconn->fetchArray();
	
	
	if(!$row['reg_no'])
		{
			header('Location:userlogin.php?submit=1');	
			die;
		}
	//echo $row['reg_no']; die;
	
	//	$dbconn->query("select * from fine where last_date=CURRENT_DATE()+ INTERVAL 50 DAY");
	//$dbconn->query("select * from fine where DATE_SUB(CURDATE(),INTERVAL 100 DAY)<=last_date");
	
	
	//$dbconn->query("SELECT INTERVAL 2 DAY + fine_date,fine,fine_date FROM fine where reg_no=".$row['reg_no']);
	
	
	$resultset = $dbconn->query("SELECT DATEDIFF(CURRENT_DATE(),fine_date)DAY , fid,fine,reg_no,rel_days,status FROM fine WHERE reg_no =".$row['reg_no']." AND status=1 ORDER BY status DESC");

	$row1=$dbconn->fetchArray();
	
	$leftdays= $row1['rel_days']-$row1['DAY'];
//	echo $leftdays;
//	die;
//	$fineinc=$row1['fine']+='50';
//				echo $fineinc."<br/>";
//				die;
	
//	echo $leftdays;
	//die;	
		
//	if($leftdays < '-3' )
//		{
//			$row1['fine']+='50';
//		echo $sqlu="update fine set fine=".$row1['fine']." where reg_no=".$row['reg_no'];
//			echo" Warning :: You Cannot Login Until ur due is Pending. Your Fine Will be Incremented by 50 Rs. ";
//			echo"<a href=userfineclear.php?reg_no=".$row1['reg_no']."&status=".($row1['status']).">Click to Pay Fine. </a>";
//		}	
		
	//die;	

//	$dbconn->query("select std.reg_no,std.roll_no,std.st_name,std.father_name,std.mother_name,std.age,std.sex,std.addres,std.city,std.state,std.pin,std.mobile,std.email,std.password,std.course_id,std.sem_id,std.uploadedfile,std.status,fin.fine,fin.rel_days,fin.status,fin.fid FROM student1 std LEFT JOIN fine fin ON std.reg_no=fin.reg_no where std.reg_no=".($row['reg_no'])." and fin.status='1'");
	
//	$row5=$dbconn->fetchArray();
	
//	." and fin.status='1'"
//	echo"<pre>";
//	print_r($row5);
//	echo"</pre>";
//	die;

	
//	$dbconn->query("select * from fine where reg_no=".$row['reg_no']." AND status='1'");
//	$row2=$dbconn->fetchArray();
	
	

//	die;
	//foreach($row1 as $row)
	

/*	$row1['rel_days']+=14;
	echo $row1['rel_days'];
	if($row1['rel_days']+=7)
	{
		$row1['fine']+=50;		
		echo $row1['fine'];
	}
	if($row1['rel_days']+=14)
	{
		$row1['fine']+=100;
		echo $row1['fine']; 
	}
	

die;	
*/	
		
	
	if(empty($row1))
	{
		//redirect to homepage		
		
		$_SESSION['st_name']=$uname;	
		header('Location:codeuserlogin.php?reg_no='.($row['reg_no']).'&status='.($row1['status'])."&fine=".($row1['fine']));
	}
	
	else
	{
		if($row1['rel_days'] < $row1['DAY'])
		{
//			$sql = "SELECT * FROM fine_date WHERE date=current_date()";
//			if(/*record not found*/)
//			{
				
//			}
			//$fine = $row1['fine']+($row1['fine']*10/100)* $row1['DAY'];
			$totaldays=($row1['DAY']-$row1['rel_days']);
			//echo $totaldays;
			
			//if($totaldays > 30)
			
			if(($leftdays < '0') && $leftdays>= '-5')
			{
				$fineinc=$row1['fine']+='50';
				
			// $sqlu=mysql_query("update fine set fine=".$fineinc." where reg_no=".$row['reg_no']);
//				 header('Location:userfineclear.php?reg_no='.$row1['reg_no'].'&status='.($row1['status']).'&fine='.$fine);
				 
			
			
			echo" Warning :: You Cannot Login Until ur due is Pending. Your Fine has been Incremented by 50 Rs. ";
			echo"<a href=userfineclear.php?reg_no=".$row1['reg_no']."&status=".($row1['status'])."&fine=".$fineinc.">Click to Pay Fine. </a>";
			
			}	
				
			elseif(($leftdays <'-5') && ($leftdays>= '-10'))
			{
				$fineinc=$row1['fine']+='100';
		
				// $sqlu=mysql_query("update fine set fine=".$fineinc." where reg_no=".$row['reg_no']);
//				 header('Location:userfineclear.php?reg_no='.$row1['reg_no'].'&status='.($row1['status']).'&fine='.$fine);
				 
			echo" Warning :: You Cannot Login Until ur due is Pending. Your has been Incremented by 100 Rs. ";
			echo"<a href=userfineclear.php?reg_no=".$row1['reg_no']."&status=".($row1['status'])."&fine=".$fineinc.">Click to Pay Fine. </a>";	
				//redirect to payment page
			//echo" Warning :: You Cannot Login Until ur due is Pending. Your Fine Will be Incremented by 100 Rs. ";
		//	echo"<a href=userfineclear.php?reg_no=".$row1['reg_no']."&status=".($row1['status']).">Click to Pay Fine. </a>";
		
			}
			
			else
			{
				echo "You have no permission to acces your account.Contact to your Teacher ";
				echo "<a href=Userlogin.php> Back </a>";
				die;
			}	
		}
		
		else
		{
			//redirect to hompage with fine info
			$_SESSION['st_name']=$uname;	
			header('Location:codeuserlogin.php?reg_no='.($row['reg_no']).'&status='.($row1['status'])."&fine=".($row1['fine']));			
		}
	}
	
	
	
	
	
	
//	else
//	{
		

/*		elseif((($row1['rel_days']=='0')|| (!$row1['rel_days'])) && (($row1['fine']=='0')|| (!$row1['rel_days'])) && (($row1['status']=='0')|| (!$row1['rel_days'])))
		{
			$_SESSION['st_name']=$uname;
			header('Location:codeuserlogin.php?reg_no='.($row['reg_no']).'&status='.($row['status'])."&fine=".($row1['fine']));
		}	
	
	
	//elseif($row1['rel_days']< $row1['DAY'] && $row1['status']=='1')
	//	{
	//		echo" Warning :: You Cannot Login Until ur due is Pending ";
	//		echo"<a href=userfineclear.php?reg_no=".$row1['reg_no']."&status=".($row1['status'])."&fine=".($row1['fine']).">Click to Pay Fine. </a>";
	//	}
	
		

		elseif($row1['rel_days']>$row1['DAY'] && $row1['status']=='1')
		{ 	
			$_SESSION['st_name']=$uname;	
			header('Location:codeuserlogin.php?reg_no='.($row['reg_no']).'&status='.($row1['status'])."&fine=".($row1['fine']));
		}		
		
//		elseif($leftdays < '-10' )
//		{
//			$row1['fine']+='100';
//			echo $row1['fine'];
//			die;
			
//			$sqlu="update fine set fine=".$row['fine']." where reg_no=".$row['reg_no'];
//			echo" Warning :: You Cannot Login Until ur due is Pending. Your Fine Will be Incremented by 100 Rs. ";
			echo"<a href=userfineclear.php?reg_no=".$row1['reg_no']."&status=".($row1['status']).">Click to Pay Fine. </a>";
//			die;
			
//			echo" Warning :: You Cannot Login Until ur due is Pending ";
		//	echo"<a href=userfineclear.php?st_name=".$uname."&password=".$pass."&reg_no=".($row['reg_no'])."> Click to Pay Fine </a>";
//			echo"<a href=userfineclear.php?reg_no=".$row2['reg_no']."&status=".($row2['status']).">Click to Pay Fine. </a>";
			
//		}	
		
		elseif($leftdays < '-3' )
		{
			$fineinc=$row1['fine']+='50';
			echo $fineinc."<br/>";
			echo $sqlu="update fine set fine=".$fineinc." where reg_no=".$row['reg_no'];
			echo"<br/> Warning :: You Cannot Login Until ur due is Pending. Your Fine Will be Incremented by 50 Rs. ";
			echo"<a href=userfineclear.php?reg_no=".$row1['reg_no']."&status=".($row1['status'])."&fine=".$fineinc.">Click to Pay Fine. </a>";
			die;
		}		
		
		
		else
		{
		//	$_SESSION['st_name']=$uname;
		//	header('Location:codeuserlogin.php?reg_no='.($row1['reg_no']).'&status='.($row1['status'])."&fine=".($row1['fine']));
			echo" Warning :: You Cannot Login Until ur due is Pending ";
		//	echo"<a href=userfineclear.php?st_name=".$uname."&password=".$pass."&reg_no=".($row['reg_no'])."> Click to Pay Fine </a>";
			echo"<a href=userfineclear.php?reg_no=".$row1['reg_no']."&status=".($row1['status']).">Click to Pay Fine. </a>";
		}
//	}		
*/
?>
