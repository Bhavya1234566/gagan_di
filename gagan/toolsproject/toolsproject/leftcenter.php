<?php 
error_reporting(0);
include('admin/db.php');
include('cartitem.php');
$query="select * from category";
$query1="select left_ppt from sitename";
$result=mysql_query($query);
$result1=mysql_query($query1);
$row1=mysql_fetch_array($result1);
?>
<div id="center">
	
		<div id="center_left">
		
			<div class="category_heading">Categories</div>
			
			<div id="left_nav">
				<ul>
				<?php 
				while($row=mysql_fetch_array($result))
				{ ?>
				<li><a href="categorypage.php?id=<?php echo $row['category_id']; ?>" ><?php echo $row['category_name']; ?></a></li>			
				<?php } ?>
				</ul>
			</div>
			
		<div id="left_ppt"><img src="admin/<?php echo $row1['left_ppt']; ?>" alt="image" width="162px"/></div>
							
				<div class="cart_heading">Shopping Cart</div>
				
				<div class="cart_area">
				<div class="cart_txt"><a href="cart.php">Items : <?php echo $quantity; ?></a></div>
					<div class="cart_img_area">
						<div class="cart_img"><a href="cart.php"><img src="images/add_cart.png" alt="image" height="36" width="36"/></a></div>
					</div>
					
				</div>
				
				
		</div>