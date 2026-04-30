<?php
include('header.php');
include('menu.php');
?>
</div>
<div id="banner"><img src="images/special-offer-banner-2.jpg" alt="image" height="180px" width="828px"/></div>
<?php
include('leftcenter.php');
?>
<div id="center_right">
			<div class="product_heading"><table border="0" align="center"><tr><th width="200"><a href="dis10.php">10% Discount Products</a></th><th width="200"><a href="dis20.php">20% Discount Products</a></th><th width="200"><a href="dis30.php">30% Discount Products</a></th></tr></table></div>
			
			<?php 
			$gal="yes";
			$q="select * from product where discount=10";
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
					<a href="cartdb.php?msg='<?php echo $row['product_id']; ?>'" class="product_buy" style="color:#063443;">Add to Cart</a>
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
</div>
</body>
</html>

