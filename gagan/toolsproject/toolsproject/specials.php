<?php
include('header.php');
include('menu.php');
$cid=$_REQUEST['id'];
$query="select * from category where category_id=$cid";
$result=mysql_query($query);
$row=mysql_fetch_array($result);
$name= $row['category_name'];


?>
</div>
<div id="banner"><img src="images/special-offer-banner-2.jpg" alt="image" height="180px" width="828px"/></div>
<?php
include('leftcenter.php');
?>
<div id="center_right">
			<div class="product_heading"><?php echo $name; ?></div>
			<table border="0" align="center"><tr><th width="200"><a href="dis10.php">10% Discount Products</a></th><th width="200"><a href="dis20.php">20% Discount Products</a></th><th width="200"><a href="dis30.php">30% Discount Products</a></th></tr></table>
			<center><a href="dis10.php"><img src="images/10.GIF" height="200" width="200" style="margin-top:50px;"/></a>
			<a href="dis20.php"><img src="images/20.GIF" height="200" width="200"/></a>
			<a href="dis30.php"><img src="images/30.GIF" height="200" width="200"/></a></center>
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
