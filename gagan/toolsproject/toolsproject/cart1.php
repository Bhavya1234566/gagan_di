<?php error_reporting(0);
	session_start();
	$user=$_SESSION['id']; 
	include('admin/db.php');
	include('cart3.php');
	$grosspayment=0;
	include('cartitem.php');
	include('valid.php');
if($_REQUEST['action']=="add"){
 
 addtocart();

}
if($_REQUEST['action']=="delete")
{
deletecart($_REQUEST['cid']);

}
if($_REQUEST['action']=="update")
{
updateCart();

}

include('comnwelcome.php');
?>
<form action="cart.php?action=update" method="post">
<fieldset style="width:550px; color:#660000;padding:10px 10px 5px 10px; margin-left:40px; border-color:#008000;">

<table border="0" align="center"><tr><th>Product Name</th><th>Image</th><th>Price</th><th>Discount</th><th>Net Price</th><th>Quantity</th><th>Total</th><th>Remove</th></tr>
		<?php $q1="select * from cart where user_email='$user'";
		$result1=mysql_query($q1);
		while($row=mysql_fetch_array($result1))
		{
			$pid=$row['product_id'];
			$q2="select * from product where product_id=$pid";
			$result2=mysql_query($q2);
			$row1=mysql_fetch_array($result2); ?>
			<tr><td><?php echo $row1['product_name'] ?></td>
			<td><img src="admin/<?php echo $row1['product_image']; ?>" height="50px" width="50px"/></td>
			<td><?php echo $row1['product_sp']; ?></td>
			<td><?php echo $row1['discount'];?>%</td>
			<?php $dis=($row1['product_sp']*$row1['discount'])/100;
				$netsp=$row1['product_sp']-$dis;
				$total=$netsp*$row['quantity'];?>
			<td><?php echo $netsp;?></td>
			<td><input type="text" name="quantxt[]" value="<?php echo $row['quantity']; ?>" size="5" ></td>
<td><?php echo $total; ?></td>
<td><a href="cart.php?action=delete&cid=<?php echo $row['cart_id']; ?>">Remove</a></td>
<input type="hidden" name="hidcartid[]" value="<?php echo $row['cart_id'] ?>"/>
<input type="hidden" name="hidproductid[]" value="<?php echo $row['product_id']; ?>"/>
</tr>
	
		<?php $grosspayment=$grosspayment+$total; } ?></table>

<?php 
	
echo "Items : ".$quantity;
echo "</br>";
echo "Total Payable Amount : ". $grosspayment;
	echo "</br>";
?>
	<input type="submit" value="Update" onclick="return vq()"/>
	</br><a href="index.php">Continue Shopping</a></br><a href="">Check Out</a>
</fieldset></form>