<?php
	include('lib/dbconn.php');
	include('lib/dbselect.php');
	$dbconn->usersession();
	
	
	$uname=$_SESSION['st_name'];
	$reg_no=$_GET['reg_no'];
//	include('lib/dbconn.php');
//	include('lib/dbselect.php');
	
	//$dbconnstu = new dbconn();
	//$dbconnstu->dbconnection("localhost","root","","student");

	$resultstu=mysql_query("select * from student1 where reg_no=$reg_no ");

$rowstu = mysql_fetch_array($resultstu);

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
				<a href=userlogoutin.php><font color='white'> Logout </font></a>
			</div>
        </div>
		<!-- Header Ends -->

		<!-- Content Starts -->
		
				<div id='allmenu' align='center'>
						 <ul id='ul' name='menu'> 
							<?php echo"<li><a href=viewusercourse.php?reg_no=".$rowstu['reg_no']."> Courses </a></li>"; ?>
					 
							<?php echo"<li><a href=viewusersubjects.php?reg_no=".$rowstu['reg_no']."> Subjects </a></li>"; ?>
								
								<input type="hidden" name="reg_no" maxlength="26" value="<?php echo $row['reg_no']; ?>"/>
							<?php echo"<li><a href=usercheckmarks.php?reg_no=".$rowstu['reg_no']."> Exam reslut </a></li>";		?>

					
							
					
					
							<!-- <li><a href='#' class='style3'> Add Marks </a></li> -->					
						</ul>
						
					</div>
			<div id="content" align="center">
				


<?php


	//$uname=$_SESSION['st_uname'];
	$count=0;
	//$nop=0;
	//$ipp=2;
	//include('lib/dbconn.php');
	//$dbconn = new dbconn();
	//$dbconn->dbconnection("localhost","root","","student");
	$result=mysql_query("select * from subject");
	//$result=mysql_query($sql);
	//$dbconn->query("select * from course");
	while($count<=mysql_fetch_array($result))
	{
		$count++;
	}
	echo"<div align='center'><b> Total number of Records </b>".$count."</div><br/><br/>";
	//list($total)=mysql_fetch_row($result);
	//$no_of_pages= $count/2;
	//$nop=ceil($no_of_pages);
	//$page=intval(@$_GET["page"]);
	//	if(0==$page)
	//	{
	//		$page=1;
	//	}
	//	$start=$ipp*($page-1);
	//	$max=$ipp;
	$result = mysql_query("select * FROM subject ORDER BY sub_code DESC ");
	//$result=mysql_query("select sub_code from subject");

	//$row = mysql_fetch_array($result);
	//print_r($row);
		echo"<table border='1' align='center'>
				<tr bgcolor='#6D3636'>
					<th > <font color='white'> Class Name  </font></th>
					<th> <font color='white'> Subject Code </font></th>
					<th> <font color='white'> Description </font></th>
					
					
				</tr>";
	//			$n=1;
		while($row = mysql_fetch_array($result))
			{	
				
				echo"<tr >";
				echo"<td>".$row['sem_id']."</td>";
				echo"<td>".$row['sub_code']."</td>";
				echo"<td>".$row['sb_desc']."</td>";
				
				
				echo"</tr>";
				
			}	
			echo"</table><br/>";
	//		echo"<table align='center'>";
	//		if($page==1)
	//			{
	//				echo"First Prev";
	//			}
	//		else
	//			{
	//				echo"<a href='?page=1'>FIRST|</a>";
	//				$prevpage=$page-1;
	//				echo"<a href='?page=$prevpage'>PREV|</a>";
	//			}	
						
	//		if($page==$nop)
	//			{
	//				echo"NEXT LAST";			
	//			}				
	//		else
	//			{
	//				$nextpage=$page+1;
	//				echo"<a href='?page=$nextpage'>NEXT|</a>";
	//				echo"<a href='?page=$nop'>LAST|</a><br/><br/>";
	//			}
	//		echo"(Page $page of $nop) <br/>";
	//		echo"<b> No of Pages: </b>".$nop."<br/><br/><br/>";	
	//		echo"</table>";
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
