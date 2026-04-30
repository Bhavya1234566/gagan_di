<?php
include('header.php');
include('menu.php');
?>
</div>
<div id="banner"><img src="images/banner1.gif" alt="image"/></div>
<?php
include('leftcenter.php');
?>
<div id="center_right">
		<div class="product_heading">Latest Products</div>
			<?php 
			$gal="yes";
			$q="select * from product where add_2_gallery='$gal'";
			$re=mysql_query($q);
			while($row=mysql_fetch_array($re))
            { ?>
			<div id="product_box" style="margin-left:2px;">
				<div id="center_prod_box">
					<div class="product_title"><a href="details.php?msg='<?php echo $row['product_id']; ?>'"><?php echo$row['product_name']; ?></a></div>
					<div class="product_img"><a href="details.php?msg='<?php echo $row['product_id']; ?>'"><img src="admin/<?php echo $row['product_image']; ?>" alt="image" border="0" border="0" height="78px" width="120px"/></a></div>
					<div class="product_price"><del>&#2352;</del> <?php echo $row['product_sp']; ?></div>
				</div>
				<div class="product_detail_tab">
					<a href="cartdb.php?msg='<?php echo $row['product_id']; ?>' " class="product_buy" style="color:#063443;">Add to Cart</a>
					<a href="details.php?msg='<?php echo $row['product_id']; ?>'" class="product_buy" style="color:#2C96B5;">Details</a>
				</div>
			</div>			
	<?php } ?>
	
	</div>
	</div>
<div id="footer">	
<?php 
include('menu.php');
include('footertxt.php');
?>

</div>
</div>
</body>
</html>
