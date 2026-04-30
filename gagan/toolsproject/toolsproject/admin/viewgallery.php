<?php
include('home.php');
include('db.php');
$q="select product_id,product_name,product_image from product where add_2_gallery='yes'";
$r=mysql_query($q);
?>

<table border="5" align="center" bordercolor="#006A6A" cellspacing="0">
<tr>
<th>Product Name </th>
<th>Product Image</th>
<th>Delete form Gallery</th>
</tr>
<?php while($row=mysql_fetch_array($r))
{ ?>
<tr>
<td><?php echo $row['product_name']; ?></td>
<td><img src="<?php echo $row['product_image']; ?>" height="60px" width="60px"/></td>
<td><a href="deletegallery.php?id=<?php echo $row['product_id'];?>">Delete</a></td>
</tr>
<?php } ?>
</table>
