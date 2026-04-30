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
<div id="banner"><img src="admin/<?php echo $row['category_banner']; ?>" alt="image" height="180px" width="828px"/></div>
<?php
include('leftcenter.php');
?>
<div id="center_right">
			<div class="product_heading"><?php echo $name; ?></div>
			<?php 
			$query1="select * from product where category_id=$cid";
			$result1=mysql_query($query1);
			while($row1=mysql_fetch_array($result1)) 
			{ 
			?>
			<div id="product_box" style="margin-left:2px;">
				<div id="center_prod_box">
					<div class="product_title"><a href="details.php?msg=<?php echo $row1['product_id']; ?>"><?php echo $row1['product_name']; ?></a></div>
					<div class="product_img"><a href="details.php?msg=<?php echo $row1['product_id']; ?>"><img src="admin/<?php echo $row1['product_image']; ?>" alt="image" border="0" height="78px" width="120px"/></a></div>
					<div class="product_price"><del>&#2352;</del> <?php echo $row1['product_sp']; ?></div>
				</div>
				
				<div class="product_detail_tab">
					<a href="cartdb.php?msg='<?php echo $row['product_id']; ?>'" class="product_buy" style="color:#063443;">Add to Cart</a>
					<a href="details.php?msg=<?php echo $row1['product_id']; ?>" class="product_buy" style="color:#2C96B5;">Details</a>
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
