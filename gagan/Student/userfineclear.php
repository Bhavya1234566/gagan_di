<?php 
	include('lib/dbconn.php');
	include('lib/dbselect.php');
	$reg_no=$_REQUEST['reg_no'];
	
	$status=$_REQUEST['status'];
	$fineinc=$_REQUEST['fine'];
	 $sqlu=mysql_query("update fine set fine=".$fineinc." where reg_no=".$reg_no. "and status=".$status);
	//echo $fineinc;
	//die;	
	//echo $status;
	//$fine=$_REQUEST['fine'];
	
	//echo $sqlu="update fine set fine=".$fine." where reg_no=$reg_no";

?>
<?php
	
//	include('lib/dbconn.php');
//	include('lib/dbselect.php');
//	$dbconn->usersession();	
//	session_start();
	
//	$uname=$_REQUEST['st_name'];
//	$pass=$_REQUEST['password'];	
	$reg_no=$_REQUEST['reg_no'];
	$status=$_REQUEST['status'];
	//echo $reg_no;
	//$sem_id=$_GET['sem_id'];
	//echo $sem_id;
	//$sem_id=$_GET['sem_id'];
	//echo $reg_no;
	//include('lib/dbconn.php');
	//include('lib/dbselect.php');
	
//	$dbconn->query("select * from subject");
//	$row1=$dbconn->fetchArray();
	//echo "<pre>";
	//print_r($row1);
	
	
//	$dbconn->query("select * from classes");
//	$row2=$dbconn->fetchArray();
	//print_r($row2);	
	
	
//	$dbconn->query("SELECT std.reg_no,std.roll_no,std.st_name,std.sem_id,std.uploadedfile,sub.sub_code FROM student1 std LEFT JOIN subject sub ON std.sem_id = sub.sem_id where std.reg_no = $reg_no"); 

	$dbconn->query("select * from fine where reg_no=$reg_no and status=$status");
	while($row=$dbconn->fetchArray())
	{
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

</head>

<body>
<form action="codepayfine.php" method="post" enctype="multipart/form-data" name="form1" id="form1" >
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
			 <div align='right'>
				<?php echo"<a href=changepass.php?reg_no=".$row['reg_no']."> <font color='white'> Change Password </font></a>"; ?>
			</div>
			
					
        </div>
		<!-- Header Ends -->

		<!-- Content Starts -->
			<div id="content">
           	  <br/><br/><div id="contstudent">
					<div id="conttextup">
						<label> ...........Pay Fine..........   </label>
					</div>
				  	<?php
						
					//	echo"<div align='right'><img src='/Navjot/Student/".$row['uploadedfile']."' style='width:100px; '/></div>";
						?>
				  <div id="contbox">
	   				 	
						
					  <p>
					    <label name='reg_no'>Reg Number: </label>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<label name='reg_no'> <?php echo $row['reg_no']; ?></label>
<input type="hidden" name="reg_no" value="<?php echo $row['reg_no']; ?>" />
					  </p>
					  <p>
					    <label name='roll_no'>Roll No: </label>
					    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					    
					    
					<label name='roll_no'><?php echo $row['roll_no']; ?>
					    </label>
						<input type="hidden" name="roll_no" value="<?php echo $row['roll_no']; ?>" />
					  </p>
					  <p>
					    <label name='st_name'>Name: &nbsp;&nbsp;</label>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<label>

					<label name='st_name'><?php echo $row['st_name']; ?>
</label>

					<input type="hidden" name="st_name" value="<?php echo $row['st_name']; ?>" />
					  </p>
				    <p><label name='sem_id'>Class:</label>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
					  <label>
					  <label name='sem_id'>	<?php echo $row['sem_id']; ?>					  </label>
					  <label></label>
				      </label>
					  
					  <input type="hidden" name="sem_id" value="<?php echo $row['sem_id']; ?>" />
					  
					  
					  </p>
				    <div id="div">
				      <label>Total Fine  :&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                     
&nbsp; </label>
						<label name='fine'>	<?php echo $row['fine']; ?></label>
                     	
						<input type="hidden" name="pay_fine" value="<?php echo $row['fine']; ?>" />
</div>
					  <div id="div2">
                        <p>
                          <label>Payment date :&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
                          <input type="text" name="pay_date" id="pay_date" />
                          &nbsp;
                          
                          </label>
                          </label>
                          &nbsp;</p>
				    </div>
				   
					  <div id="div12">
                        <p>
                          <label>:<br />  
                          &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                          
						  <input type="hidden" name="reg_no" value="<?php echo $reg_no; ?>" /> 
						  
						  <input type="submit" name="Submit" value="Submit" />
                          </label>
                          </label>
                          <label>
                          <input type="reset" name="Submit2" value="Cancel" />
                          </label>
						  <!--<a href="ViewStudent.php"><label>View All</label></a> -->
                          <label> </label>
                        </p>
				    </div>
					  <p>&nbsp;</p>
			    </div>
				
				    <p>&nbsp;</p>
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
	
	
<?php	
  }  
?>