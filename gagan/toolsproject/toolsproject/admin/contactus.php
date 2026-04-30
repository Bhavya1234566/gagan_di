<?php include('header.php');
include('menu.php');
include('admin/db.php');
include('valid.php');
$query="select * from contact_info";
$result=mysql_query($query);
$row=mysql_fetch_array($result);
$adrs=$row['address'];
$city=$row['city'];
$state=$row['state'];
$cntry=$row['country'];
$email=$row['email'];
$phn_no= $row['phn_no'];
?>
		
	<div id="banner"><img src="images/contact_us_banner.png" alt="image" style="height:180px; width:828px;"/></div>
	
	<?php include('leftcenter.php'); ?>
	
		<div id="center_right">
			<div class="product_heading">Contact Us</div>
			
			<div class="contact_area">
			
				<div class="contact_upper">
				
					<div class="contact_addrs"><span class="address_title">Address:</span><br />
					<?php echo $adrs;  ?><br /><?php echo $city; ?><br />
					<?php echo $state; ?><br /><?php echo $cntry;  ?>
					</div>
					<div class="addres_right">
					
					<span class="address_title">EMail:</span><br />
					<?php echo $email; ?><br />
					<span class="address_title">Ph. No.</span><br />
					<?php echo $phn_no; ?>
					</div>
					
				</div>
				
				<div class="contact_lower">
				<?php if($_GET['msg']=='feed')
					{ ?>
					<font style="color:#FF0000; font-size:24px; font-weight:bold;"><center>Your feedback has been delivered</center></font><br />
					<?php } 
					
					?>	
				<form action="feedback.php" method="post">
				<table border="0" align="center" style="margin-top:20px;">
				<tr><th colspan="2">
				
					<span class="address_title" > Your Feedback</span><br />
					</th></tr>
					<tr><th>
					Name </th><td><input type="text" name="fname" id="fname"/></td></tr>
					<tr><th>EMail</th><td> <input type="text" name="femail" id="femail"  /></td></tr>
					<tr><th>Phn. No.</th><td><input type="text" name="fphn" id="fphn"/></td></tr>
				<tr><th>Comment</th><td><textarea cols="15" rows="3" name="fcmnt" id="fcmnt"></textarea></td></tr>
				<tr><th colspan="2"><br /><input type="submit" value="Submit" onclick="return vfeed()" style="color:#660000; font-weight:bold;"/></th></tr>
					
					</table>
				</form>	
				</div>
				
			</div>
			
		
	
	</div>
	
	<div id="footer">
		<?php include('menu.php');
		include('footertxt.php');
		 ?>
		
		
</div>
</div>
</body>
</html>