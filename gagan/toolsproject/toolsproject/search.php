<?php 
include('header.php');
include('menu.php');
$word=$_POST['searchtxt'];
include('admin/db.php');

?>
</div>
<div id="banner"><img src="images/search_results_banner.jpg" alt="image" height="180px" width="828px"/></div>
<?php
include('leftcenter.php');
?>
<div id="center_right">

			<div class="product_heading">Searched Products Are</div>
			<?php 
			 $query="select * from product where product_name like '$word%' or product_category like '$word%'";
$result=mysql_query($query); 
$num=mysql_num_rows($result);
if($num>0)
{

			while($row=mysql_fetch_array($result)) 
			{ 
			?>
			<div id="product_box" style="margin-left:2px;">
				<div id="center_prod_box">
					<div class="product_title"><a href="#"><?php echo $row['product_name']; ?></a></div>
					<div class="product_img"><a href="#"><img src="admin/<?php echo $row['product_image']; ?>" alt="image" border="0" height="78px" width="120px"/></a></div>
					<div class="product_price"><?php echo $row['product_sp']; ?>rs</div>
				</div>
				
				<div class="product_detail_tab">
					<a href="#" class="product_buy" style="color:#063443;">Add to Cart</a>
					<a href="#" class="product_buy" style="color:#2C96B5;">Details</a>
				</div>
			</div>			
	<?php } }
	else
	{?>
	<center><font color="#CC0000" style="font-size:22px; font-weight:bold;">No Product found!!!!</font></center>
	<?php } ?>
			
		</div>
	
	</div>
<div id="footer">	
<?php 
include('menu.php');
include('footertext.php');
?>

</div>
</div>
</body>
</html>
