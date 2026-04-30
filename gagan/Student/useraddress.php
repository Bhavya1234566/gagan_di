<?php
session_start();
if(empty($_SESSION['st_name']))
{
	header('location:userlogin.php');
}
$uname=$_SESSION['st_name'];
 	include('lib/dbconn.php');
	include('lib/dbselect.php');	
	//$dbconn = new dbconn();
	//$dbconn->dbconnection("localhost","root","","student");

	$result=mysql_query("select * from student1 where st_name='$uname' AND status='active'");

	$row = mysql_fetch_array($result);
	
	
	$result1=mysql_query("SELECT DATEDIFF( CURRENT_DATE(),fine_date)DAY , fine,rel_days,status FROM fine WHERE reg_no =".$row['reg_no']." AND status=1 ORDER BY status DESC");
	
	$row1 = mysql_fetch_array($result);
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

function isalpha(ele)
{
	var r=/[^a-zA-Z]+/i;
	if(r.test(ele.value))
	{
		alert("This Field allows only Alphabets.");
		ele.value="";
		ele.focus();
	}

}

function isnum(ele)
{
	var r=/\D$/i;
	if(r.test(ele.value))
	{
		alert("This Field allows only Numbers.");
		ele.value="";
		ele.focus();
	}

}

function checkval()
{
	
	if(document.forms["form1"]["addres"].value=="")
	{
		alert("Please Fill Address");
		return false;
	}
	if(document.forms["form1"]["city"].value=="")
	{
		alert("Please Fill City");
		return false;
	}
	if(document.forms["form1"]["state"].value=="")
	{
		alert("Please Fill State");
		return false;
	}
	if(document.forms["form1"]["pin"].value=="")
	{
		alert("Please Fill Pin code");
		return false;
	}
	if(document.forms["form1"]["mobile"].value=="")
	{
		alert("Please Fill Mobile Number");
		return false;
	}
	
	if(document.forms["form1"]["password"].value=="")
	{
		alert("Please Fill Password");
		return false;
	}
	return true;

}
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
				<!--<img src="images/images.jpg" />-->
				
				<?php echo"<div align='right'><a href=codeuserlogin.php?reg_no=".$row['reg_no'].'&status='.($row1['status'])."&fine=".($row1['fine'])."><img src='".$row['uploadedfile']."' style='width:100px;'/></a></div>"; ?>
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
							<?php echo"<li><a href=codeuserlogin.php?reg_no=".$row['reg_no'].'&status='.($row1['status'])."&fine=".($row1['fine'])."> Home </a></li>"; ?>
							
							<?php echo"<li><a href=useraddress.php?reg_no=".$row['reg_no'].'&status='.($row1['status'])."&fine=".($row1['fine'])."> Contact  </a></li>"; ?>
									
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
					<marquee>	<label> Address Details </label>  </marquee>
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
						<?php echo "<label> <a href=userchangeimage.php?reg_no=".$row['reg_no']."> Change Image </a></label>"; ?>
						
						
					</div>
						
				  <div id="contbox">
	   				 	
						
						
					  <p>&nbsp;</p>
					  	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<label > <font size='5px' color='#FAF9C9' face="Monotype Corsiva" style="background-color:#663300">&nbsp;&nbsp; Address Details &nbsp;&nbsp;</font></label>
					  					  
					  
					  <div id="div3">
                        <p>
                          <br/><label> <b> Address: </b>  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                          <textarea name="addres" maxlength="110" rows="1"><?php echo $row['addres']; ?></textarea>
                          &nbsp;</label>
                          </label>
                          &nbsp;</p>
				    </div>
					  <div id="div4">
                        <p>
                          <label> <b> City </b> &nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
                          <input type="text" onkeyup="isalpha(this)"  name="city" maxlength="26" value="<?php echo $row['city']; ?>"/>
                          </label>
                          </label>
                          &nbsp;</p>
				    </div>
					  <div id="div5">
                        <p>
                          <label> <b> State: </b>  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                          <input type="text" name="state" onkeyup="isalpha(this)" maxlength="26" value="<?php echo $row['state']; ?>"/>
                          </label>
                          </label>
                          &nbsp;</p>
				    </div>
					  <div id="div6">
                        <p>
                          <label><b> Pin: </b>  &nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                          <input type="text" name="pin" onkeyup="isnum(this)" maxlength="15" value="<?php echo $row['pin']; ?>"/>
                          </label>
                          </label>
                          &nbsp;</p>
				    </div>
					
					
					
					  <div id="div7"> <br/>
							&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<label > <font size='5px' color='#FAF9C9' face="Monotype Corsiva" style="background-color:#663300">&nbsp;&nbsp; Contact Details &nbsp;&nbsp;</font></label>					  	
                       <p>
                          <br/> <label><b> Mobile: </b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                          <input type="text" name="mobile" onkeyup="isnum(this)" maxlength="10" value="<?php echo $row['mobile']; ?>"/>
                          </label>
                          </label>
                          &nbsp;</p>
				    </div>
					  <div id="div8">
                        <p>
                          <label> <b> Email: </b>  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                          <input type="text" name="email" maxlength="40" value="<?php echo $row['email']; ?>"/>
                          </label>
                          </label>
                          &nbsp;</p>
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