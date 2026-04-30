<?php
	include('lib/dbconn.php');
	include('lib/dbselect.php');
	$dbconn->usersession();
	
	$uname=$_SESSION['st_name'];
 	//include('lib/dbconn.php');
	//include('lib/dbselect.php');	
	//$dbconn = new dbconn();
	//$dbconn->dbconnection("localhost","root","","student");

	$result=mysql_query("select * from student1 where st_name='$uname' AND status='active'");

	$row = mysql_fetch_array($result);
	
	//$dbconn->query("SELECT DATEDIFF( CURRENT_DATE(),fine_date)DAY , fine,rel_days,status FROM fine WHERE reg_no =".$row['reg_no']);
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


function checkval()
{
	
	if(document.forms["form1"]["image"].value=="")
	{
		alert("Please Select The Image");
		return false;
	}
	
	return true;

}
</script>


</head>

<body>
<form action="codeuserchangeimage.php" method="post" enctype="multipart/form-data" name="form1" id="form1" onsubmit="return checkval()">
  <div id="main">
    <div id="wrapper">
      <div id="container">
        <!-- header start -->
		<div id="header">
			<div id="headleft">
				<!-- <img src="images/images.jpg" /> -->
			<?php	echo"<div align='right'><a href=codeuserlogin.php?reg_no=".$row['reg_no']."><img src='".$row['uploadedfile']."' style='width:100px;'/></a></div>"; ?>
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
							<?php echo"<li><a href=codeuserlogin.php?reg_no=".$row['reg_no']."> Home </a></li>"; ?>
							
							<?php echo"<li><a href=useraddress.php?reg_no=".$row['reg_no']."> Contact </a></li>"; ?>
									
							<?php echo"<li><a href=viewusercourse.php?reg_no=".$row['reg_no']."> Courses </a></li>"; ?>
							
							
					 
							<?php //echo"<li><a href=viewusersubjects.php?reg_no=".$row['reg_no']."> Subjects </a></li>"; ?>
								
								<input type="hidden" name="reg_no" maxlength="26" value="<?php echo $row['reg_no']; ?>"/>
							<?php echo"<li><a href=usercheckmarks.php?reg_no=".$row['reg_no']."> Result </a></li>";		?>

<!--echo"<td><a href=checkmarks.php?reg_no=".$row['reg_no'].">Check Marks</a></td>";					-->
							
							<!-- <li><a href='#' class='style3'> Add Marks </a></li> -->					
						</ul>
						
					</div>
					
					
			<div id="content">
           	  <div id="contstudent">
			  		
			  		
					<div id="conttextup">
						<marquee> <label> Change Image </label> </marquee>
					</div>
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
						<!-- <label> <a href="updateuserstudent"> Change Image </a></label> -->
					</div>
						
				  <div id="contbox">
	   				 	
						
						
					  <p>&nbsp;</p>
					  						  
				    <div id="div11">
                                            
                        </label>
                   Select Image to Change:  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;<br/><br/>
                        <label>
                        <input type="file" name="uploadedfile" />
                        </label>
						
						
						
					
				    </div>
					  <div id="div12">
                        <p>
                          <label>:<br />  
                          &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                          
						  <input type="hidden" name="reg_no" value="<?php echo $row['reg_no']; ?>" /> 
						  
						  <input type="submit" name="Submit" value="Update" />
                          </label>
                          </label>
                          <label>
                          <input type="reset" name="Submit2" value="Cancel" />
                          </label>
						  
                          
                        </p>
				    </div>
					  <p>&nbsp;</p>
				  </div>
				
				    <p>&nbsp;</p>
           	  </div>			
				  <div align='center' id="message">
				<?php
					if(!empty($_GET['submit']))
						{
							echo" Your Record is updated Successfully  ";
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