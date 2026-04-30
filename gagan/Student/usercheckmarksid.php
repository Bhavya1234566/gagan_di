<?php
	include('lib/dbconn.php');
	include('lib/dbselect.php');
	$dbconn->usersession();
	
	
	//$uname=$_SESSION['st_name'];
	$reg_no=$_GET['reg_no'];
//	echo $reg_no;/
	$sem_id=$_GET['sem_id'];
	//echo $sem_id;
	$exam_period=$_GET['exam_period'];
//	echo $exam_period;
	//include('lib/dbconn.php');
	//include('lib/dbselect.php');
	//$dbconnstu = new dbconn();
	//$dbconnstu->dbconnection("localhost","root","","student");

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
<form id="form1" name="form1" method="get" action="<?php $_SERVER['PHP_SELF'] ?>">
  <div id="main">
    <div id="wrapper">
      <div id="container">
        <!-- header start -->
		<div id="header">
			<div id="headleft">
			<!--	<img src="images/images.jpg" /> -->
			<?php	echo"<div align='right'><a href=codeuserlogin.php?reg_no=".$rowstu['reg_no']."><img src='".$rowstu['uploadedfile']."' style='width:100px;'/></a></div>"; ?>
			</div>		
			<div id="headcon">
       		  <label> 
                	Student Management System
       		  </label>
			<div align='right'>
		  	</div>
			<div id="headrite">
				<label> Help Teachers to Manage Student Records.... </label>
			
			</div>
			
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
								
								<input type="hidden" name="reg_no" maxlength="26" value="<?php echo $rowstu['reg_no']; ?>"/>
							<?php echo"<li><a href=usercheckmarks.php?reg_no=".$rowstu['reg_no']."> Result  </a></li>";		?>

					
							
					
					
							<!-- <li><a href='#' class='style3'> Add Marks </a></li> -->					
						</ul>
						
					</div>
					
			<div id="content">					
					
				<div id="contstudent">	
					<div id="conttextup">
					<marquee>	<label>Marks Detail </label>  </marquee>
					</div>
				<div id="contbox1">
					<div id='resultsh'>
				


<?php


	//$uname=$_SESSION['st_uname'];
	$count=0;
	//$nop=0;
	//$ipp=2;
	//include('lib/dbconn.php');
	//$dbconn = new dbconn();
	//$dbconn->dbconnection("localhost","root","","student");
	//$dbconn->query("select * from marks where reg_no=$reg_no");
	//$row=$dbconn->fetchArray();
	//$result=mysql_query($sql);
	//$dbconn->query("select * from course");
	//while($count<=$dbconn->fetchArray())
	//{
	//	$count++;
	//}
	//echo"<div align='center'><b> Total number of Records </b>".$count."</div><br/><br/>";
	//list($total)=mysql_fetch_row($result);
	//$no_of_pages= $count/2;
	//$nop=ceil($no_of_pages);
	//$page=intval(@$_GET["page"]);
		//if(0==$page)
		//{
		//	$page=1;
		//}
		//$start=$ipp*($page-1);
		//$max=$ipp;
		//$dbconn->query("select * FROM marks where reg_no='$reg_no' and sem_id='$sem_id' and exam_period='$exam_period'");
		
		

		$dbconn->query("SELECT std.reg_no,std.roll_no,mrk.st_name,mrk.sem_id,mrk.sub_code,mrk.marks1,mrk.internalmarks,mrk.exam_period,sub.sb_desc FROM student1 std RIGHT JOIN marks mrk ON std.reg_no = mrk.reg_no LEFT JOIN subject sub ON mrk.sub_code=sub.sub_code WHERE std.reg_no = '$reg_no' AND std.sem_id='$sem_id' AND mrk.exam_period='$exam_period' order by mrk.exam_period");

//		$dbconn->query("SELECT std.reg_no,std.roll_no,mrk.st_name,mrk.sem_id,mrk.sub_code,mrk.marks1,mrk.exam_period FROM student1 std RIGHT JOIN marks  mrk ON std.reg_no = mrk.reg_no WHERE std.reg_no = '$reg_no' AND std.sem_id='$sem_id' AND mrk.exam_period='$exam_period'"); 
			
			$result = array();
			
			while($row=$dbconn->fetchArray())
			{
				$result[] = $row;
			}
		
			//$row=$dbconn->fetchArray();

			//$row =$dbconn->fetchArray();
			
		//	echo "<pre>"; 
		//	print_r($row);
		//	echo"</pre>";
			
			
			
			
			//echo"<div id='resultsh' align='center'>";
			echo"<br/><br/><label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b> Roll No: </b> </label> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
				echo"<label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$rowstu['roll_no']."</label><br/><br/>";
				
				echo"<label> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Student Name: </b> </label> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
				echo"<label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$rowstu['st_name']."</label><br/><br/>";
				
				
				echo"<label> <b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Class Name: </b> </label> &nbsp;";
				
				$dbconn->query("SELECT std.reg_no,std.roll_no,mrk.st_name,mrk.sem_id,mrk.sub_code,mrk.marks1,mrk.exam_period FROM student1 std RIGHT JOIN marks  mrk ON std.reg_no = mrk.reg_no WHERE std.reg_no = '$reg_no'");
				
				$result1 = array();
			
				while($row1=$dbconn->fetchArray())
				{
					$result1[] = $row1;
				}
				
				echo"&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<select name='sem_id'>";
						$class = array();		
						foreach($result1 as $rs1)
						//while($row=dbconn->fetchArray())
							{
								if(!in_array($rs1['sem_id'],$class))
								{
									echo"<option value=".$rs1['sem_id'].">".$rs1['sem_id']."</option>"; 
									$class[]= $rs1['sem_id'];
								}
							}
					echo"</select> <br/><br/>";		
				
				
				$dbconn->query("SELECT std.reg_no,std.roll_no,mrk.st_name,mrk.sem_id,mrk.sub_code,mrk.marks1,mrk.exam_period FROM student1 std RIGHT JOIN marks  mrk ON std.reg_no = mrk.reg_no WHERE std.reg_no = '$reg_no'");
				
				$result2 = array();
			
				while($row2=$dbconn->fetchArray())
				{
					$result2[] = $row2;
				}
				
				
				echo"<label> <b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Exam Period: </b> </label> &nbsp;";
				
				echo"&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<select name='exam_period'>";
						
						$class = array();
						foreach($result2 as $rs2)		
				
						//while($row=dbconn->fetchArray())
							{	
								if(!in_array($rs2['exam_period'],$class))
								{
									echo"<option value=".$rs2['exam_period'].">".$rs2['exam_period']."</option>"; 
									$class[]=$rs2['exam_period'];
								}	
							}
					echo"</select><br/><br/>";		
				echo" &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type='submit' name='submit' value='Check' /><br/><br/>";				
					
		echo"<table border='1' align='center'>
								<tr bgcolor='#6D3636'>";
						
								
						echo"<th > <font color='white'>Subject Name  </font></th>";
						echo"<th > <font color='white'>Subject Code  </font></th>";
						echo"<th > <font color='white'>Marks</font></th>";
						echo"<th > <font color='white'>Internal Marks</font></th>";
						
						echo"</tr>";
		//		$n=1;
//		while($row=$dbconn->fetchArray())
					
			foreach($result as $rs)
			{	
				
				echo"<tr >";
				echo"<td>".$rs['sb_desc']."</td>";
				echo"<td>".$rs['sub_code']."</td>";
				echo"<td>".$rs['marks1']."</td>";
				echo"<td>".$rs['internalmarks']."</td>";
				echo"</tr>";
				
			}	
			echo"</table><br/>";
		
		//	echo"</div>";	
		//	echo"<table align='center'>";
		//	if($page==1)
		//		{
	//				echo"First Prev";
	//			}
		//	else
			//	{
			//		echo"<a href='?page=1'>FIRST|</a>";
			//		$prevpage=$page-1;
			//		echo"<a href='?page=$prevpage'>PREV|</a>";
			//	}	
						
		//	if($page==$nop)
		//		{
		//			echo"NEXT LAST";			
		//		}				
		//	else
		//		{
		//			$nextpage=$page+1;
		//			echo"<a href='?page=$nextpage'>NEXT|</a>";
		//			echo"<a href='?page=$nop'>LAST|</a><br/><br/>";
		//		}
		//	echo"(Page $page of $nop) <br/>";
		//	echo"<b> No of Pages: </b>".$nop."<br/><br/><br/>";	
		//	echo"</table>";
		mysql_close();	

?>

</div>
		</div>
		</div>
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
