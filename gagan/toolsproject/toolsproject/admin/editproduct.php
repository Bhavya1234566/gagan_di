<?php 
include('home.php');
include('db.php');
include('validadmin.php');
$pid=$_REQUEST['pid'];
$q="select category_name from category";
$r=mysql_query($q);



$query="select * from product where product_id=$pid";
$result=mysql_query($query);
$row=mysql_fetch_array($result);
$pct=$row['product_category'];
$pn=$row['product_name'];
$pi=$row['product_image'];
$pd=$row['product_desc'];
$pc=$row['product_cp'];
$ps=$row['product_sp'];
$pq=$row['product_quan'];
$dis=$row['discount'];
?>
<form action="editproductdb.php?pid=<?php echo $pid ?>" method="post" enctype="multipart/form-data">
<table border="5" align="center" bordercolor="#006A6A" cellspacing="0">
<tr>
<th>Category Name</th>
<td>

	<select name="cname" id="cname">
    <option><?php echo $pct; ?></option>
    <?php
	
	 while($ro=mysql_fetch_array($r))
	{ ?>
	<option><?php echo $ro['category_name']; ?></option>
    <?php } ?> 
	</select>
    
</td>
</tr>
<tr>
<th>Product Name</th>
<td><input type="text" name="pname" id="pname" value="<?php echo $pn; ?>"></td>
</tr>
<tr>
<th>Product Image</th>
<td><img src="<?php echo $pi; ?>" height="60px" width="100px"/><br><input type="file" name="pfile" id="pfile" value="<?php echo $pi; ?>"></td>
</tr>
<tr>
<th>Product Description</th>
<td><textarea name="pdesc" id="pdesc" cols="15" rows="4"><?php echo $pd; ?></textarea></td>
</tr>
<tr>
<th>Product Cost Price</th>
<td><input type="text" name="cp" id="cp" value="<?php echo $pc; ?>"></td>
</tr>
<tr>
<th>Product Selling Price</th>
<td><input type="text" name="sp" id="sp" value="<?php echo $ps; ?>"></td>
</tr>
<tr>
<th>Product Quantity</th>
<td><input type="text" name="quan" id="quan" value="<?php echo $pq; ?>"></td>
</tr>
<tr>
<th>Discount(%)</th>
<td><select name="dis" id="dis">
<option><?php echo $dis; ?></option>
<option>0</option>
<option>10</option>
<option>20</option>
<option>30</option>
</select></td>
</tr>
<tr>
<th colspan="2"><input type="submit" value="Update Product" onclick="return veditprod()"></th>
</tr>

</table>
</form>