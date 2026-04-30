<?php
	error_reporting(0);
	session_start();
	$uid=$_SESSION['id'];
	if($uid!='')
	{
	$con=mysql_connect('localhost','root','');
	if(!$con)
	{
		die('could not connect'.mysql_error());
	}
	mysql_select_db('toolsproject',$con);
	
	$query="select * from profile where email='$uid'";
	$result=mysql_query($query);
	$row=mysql_fetch_array($result);
	$g=$row['gender'];
	$fn=$row['fname'];
	$ln=$row['lname'];
	$no=$row['phn_no'];
	$ad=$row['address'];
	$c=$row['city'];
	$s=$row['state'];
	$cn=$row['country'];
	$ae=$row['alt_email'];
include('header.php');
include('menu.php');
include('valid.php');


?>
</div>
<div id="banner"><img src="images/welcome_banner.jpg" alt="image" height="180px" width="828px"/></div>
<?php
include('leftcenter.php');
?>
<div id="center_right">
					<div class="product_heading">Your Account</div>
			<?php
			if($_GET['msg']==4)
			{
			?> 
			<center><font style="color:#FF0000; font-size:24px; font-weight:bold;">Your Account information has been updated....</font></center> <?php } ?><br />
            <?php include('comnwelcome.php'); ?>
            	<form action="updateacnt.php" method="post">
                     
                              
                <fieldset style="width:300px;color:#660000;padding:10px 0px 10px 20px; margin-left:150px;">
               	<legend style="color:#008000; font-weight:bold;">Personal Information</legend>
				<table border="0" align="center">
                		<tr><th>Title</th><td><select id="gen" name="gen" value="<?php echo $g; ?>">
                            
							<option>Ms</option>
                            <option>Mr.</option>
                            <option>Mrs.</option>
                        </select></td></tr>
                    <tr><th>First Name</th><td> <input type="text" name="fname" id="fname" value="<?php echo $fn;?>"/></td></tr>
                      <tr><th>Last Name</th><td> <input type="text" name="lname" id="lname" value="<?php echo $ln; ?>"/></td></tr>
                       <tr><th>Mobile No.</th><td><input type="text" name="mno" id="mno" value="<?php echo $no;?>"/></td></tr>
                      <tr><th>Address</th><td><textarea name="adrs" cols="16" rows="3" id="adrs"><?php echo $ad;?></textarea></td></tr>
                       <tr><th>City</th><td><input type="text" name="city"  id="city" value="<?php echo $c;?>"/></td></tr>
                       <tr><th>State</th><td><input type="text" name="state" id="state"  value="<?php echo $s;?>"/></td></tr>
                       <tr><th>Country</th><td><input type="text" name="cntry"  id="cntry" value="<?php echo $cn;?>"/></td></tr>
                   	
                
			
				
						<tr><th>Alternate Email</th><td><input type="text" name="altmail" id="altmail" value="<?php echo $ae;?>" /></td></tr>
                </table>        
                      	
			    </fieldset>
				
                <fieldset style="width:300px;color:#660000;padding:10px 0px 10px 20px; border:0px; margin:0px 0px  0px 150px;">
				
				<center><input type="submit" value="Update" style="color:#660000; font-weight:bold;" onclick="return validupacnt()"/></center>
				</fieldset>
			 </form>
			
		</div>
	
	</div>
<div id="footer">	
<?php 
include('menu.php');
include('footertxt.php');
?>

</div>
</div>
</div>
</body>
</html>
<?php
}
else
{
	header('location:login.php?msg=cart');
}
?>
