<?php
session_start();
if($_SESSION['id']!='')
{
include('header.php');
include('menu.php');

?>
</div>
<div id="banner"><img src="images/banner-cart-checkout.jpg" alt="image" height="180px" width="828px"/></div>
<?php
include('leftcenter.php');
?>
<div id="center_right">
			<div class="product_heading">Shopping Cart</div>
			<?php include('showcart.php'); ?>		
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
