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
										<li><a href='viewsubject.php' class='style3'> Subject </a></li>					
									</ul>
									
					</div>
			<div id="content" align="center">
					<div id="addstu">
					<label>	<a href="addsub.php"> <font size='5px' color='#FAF9C9' >--Add Subject--</font></a> </label>
				</div> <br/>



<?php


	//$uname=$_SESSION['uname'];
	$count=0;
	$nop=0;
	$ipp=10;
//	include('lib/dbconn.php');
//	include('lib/dbselect.php');
//	$dbconn = new dbconn();
//	$dbconn->dbconnection("localhost","root","","student");
	$result=mysql_query("select * from subject");
	//$result=mysql_query($sql);
	//$dbconn->query("select * from course");
	while($count<=mysql_fetch_array($result))
	{
		$count++;
	}
	echo"<div align='center'><b> Total number of Records </b>".$count."</div><br/><br/>";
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
		$result = mysql_query("select * FROM subject ORDER BY sem_id ASC LIMIT $start,$max");
		echo"<table border='1' align='center'>
				<tr bgcolor='#6D3636'>
					<th > <font color='white'> Course</font></th>
					<th > <font color='white'> Semester</font></th>
					<th> <font color='white'> Subject Code </font></th>
					<th> <font color='white'> Description </font></th>
					<th> <font color='white'> Edit </font></th>
					<th> <font color='white'> Delete </font></th>
					
				</tr>";
				$n=1;
		while($row = mysql_fetch_array($result))
			{	
				if($n%2==0)
				{
				echo"<tr >";
				echo "<td>".$row['course']."</td>";
				echo"<td>".$row['sem_id']."</td>";
				echo"<td>".$row['sub_code']."</td>";
				echo"<td>".$row['sb_desc']."</td>";
				
				//echo"<td><a href=editstudent.php?reg_no=".$row['reg_no'].">Update</a></td>";
				echo"<td><a href=editsubject.php?sub_code=".$row['sub_code']."><img src='images/edit.png 'style='width:15px;'/></a></td>";
				echo"<td><a href=deletesubject.php?sub_code=".$row['sub_code']."><img src='images/delete.png 'style='width:15px;'/></a></td>";
				echo"</tr>";
				}
				else
				{
				echo"<tr  bgcolor='#DAC9BC'>";
				echo "<td>".$row['course']."</td>";
				echo"<td>".$row['sem_id']."</td>";
				echo"<td>".$row['sub_code']."</td>";
				echo"<td>".$row['sb_desc']."</td>";
				
				//echo"<td><a href=editstudent.php?reg_no=".$row['reg_no'].">Update</a></td>";
				echo"<td><a href=editsubject.php?sub_code=".$row['sub_code']."><img src='images/edit.png 'style='width:15px;'/></a></td>";
				echo"<td><a href=deletesubject.php?sub_code=".$row['sub_code']."><img src='images/delete.png 'style='width:15px;'/></a></td>";
				echo"</tr>";	
				}
				$n=$n+1;
			}	
			
			echo"</table><br/>";
			echo"<table align='center'>";
			if($page==1)
				{
					echo"FIRST PREV &nbsp;&nbsp;";
				}
			else
				{
					echo"<a href='?page=1'>FIRST |</a>&nbsp;&nbsp;";
					$prevpage=$page-1;
					echo"<a href='?page=$prevpage'>PREV |</a>&nbsp;&nbsp;";
				}	
						
			if($page==$nop)
				{
					echo"NEXT LAST";			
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
