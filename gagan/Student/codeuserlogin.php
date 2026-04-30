<?php
 	include('lib/dbconn.php');
	include('lib/dbselect.php');
	$dbconn->usersession();
	
	$uname=$_SESSION['st_name'];
	$reg_no=$_GET['reg_no'];
	//$status=$_GET['status'];
	//$fine=$_GET['fine'];
	//$last_date=$_GET['fine_date'];
	//$pass=$_SESSION['password'];
 	//include('lib/dbconn.php');
	//include('lib/dbselect.php');	
	//$dbconn = new dbconn();
	//$dbconn->dbconnection("localhost","root","","student");
	
	$result=mysql_query("select std.reg_no,std.roll_no,std.st_name,std.sem_id,std.course_id,std.age,std.sex,std.father_name,std.mother_name,std.uploadedfile FROM student1 std WHERE std.reg_no='$reg_no' AND std.st_name='$uname'");
	
	
	
	
//	$result=mysql_query("select * from student1 where st_name='$uname' AND status='active'");

	$row = mysql_fetch_array($result);

	//$dbconn->query("SELECT INTERVAL 2 DAY + fine_date,fine,fine_date FROM fine where reg_no='$reg_no'");
	
	//$dbconn->query("SELECT DATEDIFF( CURRENT_DATE(),fine_date)DAY , fine,rel_days,status FROM fine WHERE reg_no =".$row['reg_no']." AND status=1 ORDER BY status DESC");
	//$row1=$dbconn->fetchArray();
	$result1=mysql_query("SELECT DATEDIFF( CURRENT_DATE(),fine_date)DAY , fine,rel_days,status FROM fine WHERE reg_no =".$row['reg_no']." AND status=1 ORDER BY status DESC");
	
	$row1 = mysql_fetch_array($result);

	//echo "<pre>";
	//print_r($row1);	
	//echo "</pre>";

	
//	echo "<pre>";
//	print_r($row);
//	echo "</pre>";
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Student Information System</title>
<link rel="stylesheet" type="text/css" href="css/style.css" />

<style type="text/css">
<!--
.style4 {
	font-family: "Times New Roman", Times, serif;
	font-size: 12px;
}
.style5 {color: #6D3636}
.style13 {font-family: "Times New Roman", Times, serif; font-size: 18px; color: #6D3636;}
.style14 {font-size: 18px; font-family: "Times New Roman", Times, serif;}
-->
</style>

<script type="text/javascript">

</script>


</head>

<body>
<form action="updateuserstudent.php" method="post" enctype="multipart/form-data" name="form1" id="form1" onsubmit="return checkval()">
  <div id="main">
    <div id="wrapper">
      <div id="container">
        <!-- header start -->
		<div id="header">
			<div id="headleft">
				<!--<img src="images/images.jpg" /> -->
				<?php echo"<div align='right'><a href=codeuserlogin.php?reg_no=".$row['reg_no'].'&status='.($row1['status'])."&fine=".($row1['fine'])."><img src='".$row['uploadedfile']."' style='width:100px;'/> </a></div>"; ?>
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
				<?php echo"<a href=changepass.php?reg_no=".$row['reg_no']."> <font color='white'> Change Password </font></a>"; ?>
			</div> 
			
        </div>
		<!-- Header Ends -->

		<!-- Content Starts -->
			
					<div id="usermenu1">	
						 <ul class="m-list"> 
						<!--	<li><a href='viewusercourse.php' class='style3'> Courses </a> </li> -->
							<?php echo"<li><a href=codeuserlogin.php?reg_no=".($row['reg_no']).'&status='.($row1['status'])."&fine=".($row1['fine']).">Home </a></li>"; ?>
							
							<?php echo"<li><a href=useraddress.php?reg_no=".$row['reg_no'].'&status='.($row1['status'])."&fine=".($row1['fine'])."> Contact </a></li>"; ?>
							
							<?php echo"<li><a href=viewusercourse.php?reg_no=".$row['reg_no'].'&status='.($row1['status'])."&fine=".($row1['fine'])."> Courses </a></li>"; ?>
					 
							<?php //echo"<li><a href=viewusersubjects.php?reg_no=".$row['reg_no']."> Subjects </a></li>"; ?>
								
								<input type="hidden" name="reg_no" maxlength="26" value="<?php echo $row['reg_no']; ?>"/>
							
							
							<?php echo"<li><a href=usercheckmarks.php?reg_no=".$row['reg_no'].'&status='.($row1['status'])."&fine=".($row1['fine']).">  Result </a></li>";		?>

<!--echo"<td><a href=checkmarks.php?reg_no=".$row['reg_no'].">Check Marks</a></td>";					-->
							
							<!-- <li><a href='#' class='style3'> Add Marks </a></li> -->					
						</ul>
						
				</div>
		
			<div id="content">					
					
				<div id="contstudent">	
					<div id="conttextup">
					<marquee>	<label>  Student Information </label>  </marquee>
					</div>
				<div id="contlbimg">	
					<div id="picimg">
						<div id="pics">
						<?php
						if(!$row['uploadedfile'])
						{
						echo"<img src='images/avatar.jpg' alt=''/>";
						
						}
						else
						{
						echo"<div align='right'><img src='".$row['uploadedfile']."' style='width:100px;'/></div>";
						}
						?>
						<?php echo "<label> <a href=userchangeimage.php?reg_no=".$row['reg_no']."> Change Image </a></label>"; ?>
						</div>
					</div>
				<div id="contentlab">		
				  <div id="contbox">
	   				 	
						
						
					  <p>&nbsp;</p>
					  	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<label > <font size='5px' color='#FAF9C9' face="Monotype Corsiva" style="background-color:#663300">&nbsp;&nbsp; Personal Information &nbsp;&nbsp;</font></label>
						
												
					  <p>
					  	<label> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b> Name: </b> &nbsp;&nbsp;</label>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<label>

							<?php echo $row['st_name']; ?>
</label>
					  </p>

						<p>	 
						
					    <label> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b> Roll No: </b> </label>
					    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					    <label>
					    
						 	<?php echo $row['roll_no']; ?> 
					    </label>
					  </p>
					  <p>
                        <label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b> Class: </b>  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </label>
                        
							 <?php echo $row['sem_id']; ?>
                        </p>
						
						<div id="div10">
                        <p>
                          <label> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Course:</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </label>
                          
							 <label><?php echo $row['course_id']; ?> 							 	
							 
                          &nbsp;</p>
				    </div>
					<div id="div">
					    <p>
					      <label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Age:</b>  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					        <?php echo $row['age']; ?>
                          </label>
					      </label>
					      &nbsp;</p>
				      </div>					
						<div id="div2">
                        <p>
                          <label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Gender:</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label> 
                          <label> <?php echo $row['sex'] ?> </label> 
						  
                          &nbsp;
                          
                          
                          </label>
                          &nbsp;</p>
				    </div>
						
						 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<label > <font size='5px' color='#FAF9C9' face="Monotype Corsiva" style="background-color:#663300">&nbsp;&nbsp; Parents Information &nbsp;&nbsp;</font></label>
						
						
					<p><label><label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Father's Name:</b></label>
					  </label>&nbsp; 
					  <label>
							<?php echo $row['father_name']; ?>
					  </label>
				    </p>
					  <p><label><label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Mother's Name:</b> 
					   		<?php echo $row['mother_name']; ?>
				    </label></label>&nbsp;</p>
					  
					  
					  
					  <p>&nbsp;</p>
				  </div>
				</div>
			</div>	
				    <p>&nbsp;</p>
           	  </div>	
			  
			  <?php
						
							 ?>
</label>
					  </p>
					  
					  

					</div>
			  		
			<div align='center' id="message">
				<?php
					if(!empty($_GET['submit']))
						{
							echo" Your Password is updated Successfully  ";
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




<?php

?>