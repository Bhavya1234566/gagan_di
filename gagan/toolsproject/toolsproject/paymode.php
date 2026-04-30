<?php
session_start();
if($_SESSION['id']!='')
{
include('header.php');
include('menu.php');
$cid=$_REQUEST['id'];
$query="select * from category where category_id=$cid";
$result=mysql_query($query);
$row=mysql_fetch_array($result);
$name= $row['category_name'];


?>
</div>
<?php
include('leftcenter.php');
?>
<div id="center_right">
			<div class="product_heading">Modes of Payment</div>
			<fieldset style="width:550px; color:#660000;padding:10px 10px 5px 10px; margin:50px 0px 0px 40px; border-color:#008000;">
			<legend style="color:#008000; font-weight:bold;">Choose Your Payment Mode</legend>
			<table border="0" align="center">
			<tr><th><input type="radio" name="mp" id="mp">Credit Card</th><td><img src="images/product-kreditkarte.png" width="200" height="100"/></td></tr>
			<tr><th><input type="radio" name="mp" id="mp">Cheque/DD</th><td><img src="images/SampleCheck.gif" width="200" height="100"/></td></tr>
			<tr><th><input type="radio" name="mp" id="mp">Internet Banking</th><td><img src="images/internet-banking.jpg" width="200" height="100"/></td></tr>
			<tr><th></th><th align="left" ><a href=""><img src="images/button_continue.gif"/></a></th></tr>
			</table>
			</fieldset>
			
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