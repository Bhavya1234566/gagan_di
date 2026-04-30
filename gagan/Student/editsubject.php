<?php
	include('lib/dbconn.php');
	include('lib/dbselect.php');
	$dbconn->adminsession();
	
	$sub_code=$_REQUEST['sub_code'];
	//echo $subcode;	
	//include('lib/dbconn.php');
	//include('lib/dbselect.php');
	
	//$dbconncls = new dbconn();
	//$dbconncls->dbconnection("localhost","root","","student");
	//$dbconncls->query("select * from classes");
	
	//$dbconn = new dbconn();
	//$dbconn->dbconnection("localhost","root","","student");	
	$dbconn->query("select * from subject where sub_code='$_GET[sub_code]'");
	
	while($row=$dbconn->fetcharray())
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
.style4 {font-size: 36px}
.style5 {font-size: 24px}
-->
</style>

<script type="text/javascript">
function checkval()
{
	if(document.forms["form1"]["sub_code"].value=="")
	{
		alert("Please Fill Subject Name/Code");
		return false;
	}
	
}

</script>

</head>

<body>
<form id="form1" name="form1" method="get" action="updatesubject.php" onsubmit="return checkval()">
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
		<div id="content">
					<div id='contmenu'>
						 <ul class='m-list'> 
							<li><a href='viewstudent.php' class='style3'> Student </a> </li>
							<li><a href='viewcourse.php' class='style3'> Course  </a></li>
							<li><a href='viewclass.php' class='style3'> Class </a></li>				
							<li><a href='viewsubject.php' class='style3'> Subject </a></li>					
						</ul>
									
					</div>
					
              	<div id="contsub">
					<div id="conttextup1">
						  <marquee> <label> Update Subject  </label> </marquee>
				  	</div>
				
              	  
						<label><br />
						Class Name: &nbsp;&nbsp;&nbsp; 
						<label> <?php echo $row['sem_id']; ?>
						<!--<select name="sem_id">
							 <?php  /*echo'<option value='.$row['sem_id'].'>'.$row['sem_id']."</option>"; 					
							 	
							 while($rowcls=$dbconncls->fetchArray())
							 		{
									echo'<option value='.$rowcls['sem_id'].'>'.$rowcls['sem_id'].' </option>';
							 		} */
							 ?>
						
						</select>
						-->
						
						<br />
						<br />
						Subject Name:&nbsp;  
                         <label> <?php echo $row['sub_code'] ?> </label>
                        <br />
						<br />
						</label>
						Subject Desc :&nbsp; 
						 <label>
						<textarea name="sb_desc" size="90"><?php echo $row['sb_desc'] ?></textarea>
						</label>
				  <p>&nbsp;</p>
				  <p>
			        <label>
					
					
					<input type="hidden" name="sub_code" value="<?php echo $row['sub_code']; ?>" />
				     <input type="submit" name="Submit" value="Update" />
			        </label>
				    <label>
				    <input type="reset" name="Submit2" value="Cancel" />
				    </label>
						<a href="viewsubject.php">
				  			<label>View All Subjects</label>
				  		</a>
				  <br />
						   </label>	  
                  </p>
       	  </div>
			  
			  
			 
			
			<div align='center' id="message">
				<?php
					if(!empty($_GET['submit']))
						{
							echo" Record Updated";
						}
							

				?>	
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