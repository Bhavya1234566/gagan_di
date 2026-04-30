<?php
	include('lib/dbconn.php');
	include('lib/dbselect.php');
	$dbconn->usersession();
	
//$uname=$_SESSION['st_name'];
	$reg_no=$_GET['reg_no'];
//	include('lib/dbconn.php');
//	include('lib/dbselect.php');
	
//	$dbconnstu = new dbconn();
//	$dbconnstu->dbconnection("localhost","root","","student");
	//$dbconn->query("select * from subject ");
	//$row1=$dbconn->fetchArray();
	
	$dbconn->query("select * from student1 where reg_no=$reg_no ");

	$rowstu =$dbconn->fetchArray();
	
	//$dbconn->query("SELECT DATEDIFF( CURRENT_DATE(),fine_date)DAY , fine,rel_days,status FROM fine WHERE reg_no =".$rowstu['reg_no']);
	//$row1=$dbconn->fetchArray();
	
	

?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Student Information System</title>
<link rel="stylesheet" type="text/css" href="css/style.css" />

<style type="text/css">
<!--
.style3 {color: #6D3636}
-->
</style>
</head>

<body>
<form id="form1" name="form1" method="get" action="">
  <div id="main">
    <div id="wrapper">
      <div id="container">
        <!-- header start -->
		<div id="header">
			<div id="headleft">
				<!-- <img src="images/images.jpg" /> -->
				<?php echo"<div align='right'><a href=codeuserlogin.php?reg_no=".$rowstu['reg_no']."><img src='".$rowstu['uploadedfile']."' style='width:100px;'/></a></div>"; ?>
			</div>		
			<div id="headcon">
       		  <label> 
                	Student Management System
					
       		  </label>
		  	</div>
			<div id="headrite">
				<label> Help Teachers to Manage Student Records.... </label>
			
			</div>
			
			<div align='right'>
				<a href=userlogoutin.php><font color='white'> Logout </font></a>
			</div>
			<div align='right'>
				<?php echo"<a href=changepass.php?reg_no=".$rowstu['reg_no']."> <font color='white'> Change Password </font></a>"; ?>
			</div>
			
        </div>
		<!-- Header Ends -->

		<!-- Content Starts -->
		
					<div id="usermenu1">	
						 <ul class="m-list">						 	
						 <?php echo"<li><a href=codeuserlogin.php?reg_no=".$rowstu['reg_no']."> Home </a></li>"; ?>
						 	
							<?php echo"<li><a href=useraddress.php?reg_no=".$rowstu['reg_no']."> Contact </a></li>"; ?>
							
							<?php echo"<li><a href=viewusercourse.php?reg_no=".$rowstu['reg_no'].">  Courses </a></li>"; ?>
					 
							<?php // echo"<li><a href=viewusersubjects.php?reg_no=".$rowstu['reg_no']."> Subjects </a></li>"; ?>
					
							<?php echo"<li><a href=usercheckmarks.php?reg_no=".$rowstu['reg_no'].">  Result  </a></li>";		?>
					
							
					
					
							<!-- <li><a href='#' class='style3'> Add Marks </a></li> -->					
						</ul>
						
					</div>

			<div id="content">					
					
				<div id="contstudent">	
					<div id="conttextup">
					<marquee>	<label>Course Details </label>  </marquee>
					</div>
				<div id="contbox1">
					<div id='resultsh'>
<?php

//session_start();
	$count=0;
//	$nop=0;
//	$ipp=2;
	//include('lib/dbconn.php');
//	$dbconn = new dbconn();
//	$dbconn->dbconnection("localhost","root","","student");
//	$result=mysql_query("select * from course");
	//$result=mysql_query($sql);
	//$dbconn->query("select * from course");
//	while($count<=mysql_fetch_array($result))
//	{
//		$count++;
//	}
//	echo"<div align='center'><b> Total number of Records </b>".$count."</div><br/><br/>";
//	list($total)=mysql_fetch_row($result);
//	$no_of_pages= $count/2;
//	$nop=ceil($no_of_pages);
//	$page=intval(@$_GET["page"]);
//		if(0==$page)
//		{
//			$page=1;
//		}
//		$start=$ipp*($page-1);
//		$max=$ipp;
	// $result = mysql_query("select student1.course_id,course.course_id,course.course_desc where student1.course_id=course.course_id");
		
		
		//$row = mysql_fetch_row($result);
		//print_r($row);
		//$result=mysql_query("select course_id from student1 where reg_no=$reg_no");
		$dbconn->query("SELECT std.roll_no,sub.sub_code,sub.sb_desc,cou.course_id,cou.course_desc FROM student1 std RIGHT JOIN subject sub ON std.sem_id = sub.sem_id LEFT JOIN course cou ON cou.course_id = std.course_id WHERE std.reg_no = $reg_no"); 
	
			$row=$dbconn->fetchArray();
//			$result=array($row=$dbconn->fetchArray());
			
				//$rs[]=$result;				
			
			//$rs1=$rs;
			echo"<pre>";
//			print_r($result);
			echo"</pre>";
			
	
//		$row=$dbconn->fetchArray();
		
				
				
				echo"";
				echo"<br/><br/><label> <b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Roll No: </b> </label> ";
				echo"<label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$rowstu['roll_no']."</label><br/><br/>";
				
				echo"<label> <b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Course Name: </b> </label> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
				echo"<label>".$rowstu['course_id']."</label><br/><br/>";
				
				
				echo"<label> <b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Course Description: </b> </label> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
				echo"<label>".$row['course_desc']."</label><br/><br/><br/><br/>";
			
		
		echo"<table border='1' align='center'>
				<tr bgcolor='#6D3636'>
				
					<th > <font color='white'> Subject Code  </font></th>
					<th > <font color='white'> Subject Desc  </font></th>
				
					
				</tr>";
//				$n=1;

			$dbconn->query("SELECT std.roll_no,sub.sub_code,sub.sb_desc,cou.course_id,cou.course_desc FROM student1 std RIGHT JOIN subject sub ON std.sem_id = sub.sem_id LEFT JOIN course cou ON cou.course_id = std.course_id WHERE std.reg_no = $reg_no");
				$result1 = array();

				while($row1=$dbconn->fetchArray())
				{
					$result1[] = $row1;
				}
				
				$rs1=$result1;
				
//				while($row=$dbconn->fetchArray())
					
					foreach($result1 as $rs1)
			
					{
					echo"<tr >";
				//	echo"<td>".$row['roll_no']."</td>";
					echo"<td>".$rs1['sub_code']."</td>";		
					echo"<td>".$rs1['sb_desc']."</td>";		
					//echo"<td>".$row['course_id']."</td>";		
					//echo"<td>".$row['course_desc']."</td>";		
					echo"</tr>";
					}
									
			echo"</table><br/>";
			
			echo"";
//			echo"<table align='center'>";
//			if($page==1)
//				{
//					echo"First Prev";
//				}
//			else
//				{
//					echo"<a href='?page=1'>FIRST|</a>";
//					$prevpage=$page-1;
//					echo"<a href='?page=$prevpage'>PREV|</a>";
//				}	
//						
//			if($page==$nop)
//				{
//					echo"NEXT LAST";			
//				}				
//			else
//				{
//					$nextpage=$page+1;
//					echo"<a href='?page=$nextpage'>NEXT|</a>";
//					echo"<a href='?page=$nop'>LAST|</a><br/><br/>";
//				}
//			echo"(Page $page of $nop) <br/>";
//			echo"<b> No of Pages: </b>".$nop."<br/><br/><br/>";	
//			echo"</table>";
	
	mysql_close();	

?>

	</div>
		</div>
		</div>
		</div>
		
		<div align='center' id="message">
				<?php
					if(!empty($_GET['submit']))
						{
							echo" <b>Record Updated </b>";
						}
							
				?>	
			</div>
			
		<!-- Content Ends -->
		
		<!-- Footer Starts -->
			<div id="footer">
				<div id="ftext">
					<label> &copy;  Copyright @ 2016 </label>
				</div>
			
			</div>
		
		<!-- Footer Ends -->			
				
      </div>
    </div>
  </div>

</form>
</body>
</html>
