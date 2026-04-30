<?php
include('header.php');
include('menu.php');
$cid=$_REQUEST['msg'];
$query="select * from product where product_id=$cid";
$result=mysql_query($query);
if($row=mysql_fetch_array($result)) 
{ 
	$name= $row['product_name'];
	$cat=$row['product_category'];
	$img=$row['product_image'];	
	$desc=$row['product_desc'];
	$psp=$row['product_sp'];
	$dis=$row['discount'];
}
		



?>
</div>
<div id="banner"><img src="images/DetailsBanner.png" alt="image" height="180px" width="828px"/></div>
<?php
include('leftcenter.php');
?>
<div id="center_right">
			
			<div class="product_heading">Detail of <?php echo $name; ?></div>
				<div class="contact_area" >
				<div class="detail_img"><img src="admin/<?php echo $img;?>" alt="image" height="120px" width="120px" style="border:1px solid #063443"/></div>
				<div class="detail_txt">
				<font color="#063443" style="font-weight:bold; font-size:18px;">
					Product Name : <?php echo $name; ?></br>
					Product Category : <?php echo $cat; ?></br>
					
					Price : <?php echo $psp; ?>rs</br>
					Discount : <?php echo $dis; ?>%</br>
					<table border="0" bgcolor="#D0E8F2"><tr><th>
					Description : </th><td>
					<textarea cols="20" rows="10" style="background:#D0E8F2; font-color:#063443; font-weight:bold;"><?php echo $desc; ?></textarea>
				</td></tr>
				
				<tr><th><a href="cartdb.php?msg='<?php echo $row['product_id']; ?>'" class="product_buy" style="color:#2C96B5;">Add to Cart</a></th></tr></table></font>
				</div>
				</div>		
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
