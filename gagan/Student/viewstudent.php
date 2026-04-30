<?php
	include('lib/dbconn.php');
	include('lib/dbselect.php');
	$dbconn->adminsession();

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
				<img src="images/images.jpg" />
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
				<a href=adminlogoutin.php><font color='white'> Logout </font></a>
			</div>
			
        </div>
		<!-- Header Ends -->

		<!-- Content Starts -->
		
			<div id='contmenu'>
									 <ul class='m-list'> 
										<li><a href='viewstudent.php' class='style3'> Student </a> </li>
										<li><a href='viewcourse.php' class='style3'> Course  </a></li>
										<li><a href='viewclass.php' class='style3'> Class </a></li>				
										<li><a href='viewsubject.php' class='style3'>Subject </a></li>					
									</ul>
									
					</div>
					
					
						
			<div id="content" align="center">
				
				<div id="table-cont">
				
					<div id="addstu">
						<label>	<a href="addstud.php"> <font size='5px' color='#FAF9C9' >-Add Student-</font></a> </label> 
					</div> <br/>
				

<?php

	//session)_start();
	//$uname=$_SESSION['uname'];
	
	$count=0;
	$nop=0;
	$ipp=10;
	

	$result=mysql_query("select * from student1");
	//$result=mysql_query($sql);
	//$dbconn->query("select * from course");
	while($count<=mysql_fetch_array($result))
	{
		$count++;
	}
	echo"<div align='center'><b>  Total number of Records </b>".$count."</div><br/><br/>";
	list($total)=mysql_fetch_row($result);
	$no_of_pages= $count/10;
	$nop=ceil($no_of_pages);
	$page=intval(@$_GET["page"]);
		if(0==$page)
		{
			$page=1;
		}
		$start=$ipp*($page-1);
		$max=$ipp;
		$result = mysql_query("select * FROM student1 ORDER BY status ASC LIMIT $start,$max");
		echo"<table border='1' align='center'>
				<tr bgcolor='#6D3636'>
					<th > <font color='white'> Image </font></th>
					<th > <font color='white'> Reg No. </font></th>
					<th> <font color='white'>Roll No </font></th>
					<th> <font color='white'>Student name </font></th>
					<th> <font color='white'>Gender </font></th>
					<th> <font color='white'>Mobile No </font></th>
					
					<th> <font color='white'>Course </font></th>
					<th> <font color='white'>Class/Semester </font></th>
					<th> <font color='white'>Status </font></th>
					<th colspan=5> <font color='white'>ACTION </font></th>
					
					

				</tr>";
				$n=1;
		while($row = mysql_fetch_array($result))
			{	
				if($n%2==0)
				{
				echo"<tr >";
				//<img src="uplooad/image.png"/>
				echo"<td><img src='".$row['uploadedfile']."'style='width:30px;'/></td>";
				echo"<td>".$row['reg_no']."</td>";
				echo"<td>".$row['roll_no']."</td>";
				echo"<td>".$row['st_name']."</td>";
				echo"<td>".$row['sex']."</td>";
				echo"<td>".$row['mobile']."</td>";
				
				echo"<td>".$row['course_id']."</td>";
				echo"<td>".$row['sem_id']."</td>";
				echo"<td>".$row['status']."</td>";
				echo"<td><a href=editstudent.php?reg_no=".$row['reg_no']."><img src='images/edit.png 'style='width:15px;'/></a></td>";
				echo"<td><a href=deletestudent.php?reg_no=".$row['reg_no']."><img src='images/delete.png 'style='width:15px;'/></a></td>";
				echo"<td><a href=checkmarks.php?reg_no=".$row['reg_no'].">Check Marks</a></td>";
				echo"<td><a href=addmarks.php?reg_no=".($row['reg_no'])."&sem_id=".($row['sem_id']).">Add Marks</a></td>";
				echo"<td><a href=addfine.php?reg_no=".($row['reg_no'])."&sem_id=".($row['sem_id']).">Add Fine </a></td>";
				echo"</tr>";
				}
				else
				{
				echo"<tr  bgcolor='#DAC9BC' >";
				//<img src="uplooad/image.png"/>
				echo"<td><img src='".$row['uploadedfile']."'style='width:30px;'/></td>";
				echo"<td>".$row['reg_no']."</td>";
				echo"<td>".$row['roll_no']."</td>";
				echo"<td>".$row['st_name']."</td>";
				echo"<td>".$row['sex']."</td>";
				echo"<td>".$row['mobile']."</td>";
				
				echo"<td>".$row['course_id']."</td>";
				echo"<td>".$row['sem_id']."</td>";
				echo"<td>".$row['status']."</td>";
				echo"<td><a href=editstudent.php?reg_no=".$row['reg_no']."><img src='images/edit.png 'style='width:15px;'/></a></td>";
				echo"<td><a href=deletestudent.php?reg_no=".$row['reg_no']."><img src='images/delete.png 'style='width:15px;'/></a></td>";
				echo"<td><a href=checkmarks.php?reg_no=".$row['reg_no'].">Check Marks</a></td>";
				echo"<td><a href=addmarks.php?reg_no=".($row['reg_no'])."&sem_id=".($row['sem_id']).">Add Marks</a></td>";
				echo"<td><a href=addfine.php?reg_no=".($row['reg_no'])."&sem_id=".($row['sem_id']).">Add Fine </a></td>";
				echo"</tr>";
				
				
				}
				$n=$n+1;
			}	
			echo"</table><br/>";
			echo"<table align='center'>";
			if($page==1)
				{
					echo"FIRST  PREV &nbsp;&nbsp;";
				}
			else
				{
					echo"<a href='?page=1'>FIRST |</a>&nbsp;&nbsp;";
					$prevpage=$page-1;
					echo"<a href='?page=$prevpage'>PREV |</a>&nbsp;&nbsp;";
				}	
						
			if($page==$nop)
				{
					echo"&nbsp;&nbsp;NEXT  LAST";			
				}				
			else
				{
					$nextpage=$page+1;
					echo"<a href='?page=$nextpage'>NEXT |</a>&nbsp;&nbsp;";
					echo"<a href='?page=$nop'>LAST |</a><br/><br/>";
				}
			echo"<br/>(Page $page of $nop) <br/>";
			echo"<b> No of Pages: </b>".$nop."<br/><br/><br/>";	
			echo"</table>";
		mysql_close();	

?>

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
