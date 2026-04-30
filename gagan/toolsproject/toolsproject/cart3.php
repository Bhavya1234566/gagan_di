 <?php
include('admin/db.php');
function updatecart()
{
	 $cartId     = $_POST['hidcartid'];
	$productId  = $_POST['hidproductid'];
	
	$itemQty    = $_POST['quantxt'];
	
	
	$numItem    = count($itemQty);
	$numDeleted = 0;
	$notice     = '';
	
	for ($i = 0; $i < $numItem; $i++) {
		$newQty = (int)$itemQty[$i];
	
				// update product quantity
			$sql = "UPDATE cart
					SET quantity = $newQty
					WHERE cart_id = {$cartId[$i]}";
				
			
			mysql_query($sql);
		}
}
function deletecart($cartid)
{
	$sql1="delete from cart where cart_id=$cartid";
	mysql_query($sql1);
}
	?>
