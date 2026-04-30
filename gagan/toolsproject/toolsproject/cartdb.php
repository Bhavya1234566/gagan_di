<?php 
include('admin/db.php');
session_start();
$user=$_SESSION['id'];
if($user=='')
{
	header('location:Login.php?msg=cart');
}
else
{	
	$pid=$_GET['msg'];
	$sql="select * from cart where product_id=$pid and user_email='$user'";
	$result=mysql_query($sql);
	$num=mysql_num_rows($result);
	echo $num;
	if($num>0)
	{
	$row=mysql_fetch_array($result);
		$quan=$row['quantity'];
		
		$newquan=$quan+1;
		$sql1="update cart set quantity=$newquan where product_id=$pid and user_email='$user'";
		$result2=mysql_query($sql1);
		if($result2)
		{
			header('location:cart.php');
		}	
	}

	else
	{
		$q="insert into cart(product_id,user_email,quantity) values($pid,'$user',1)";
		$result1=mysql_query($q);
		if($result1)
		{ 
			header('location:cart.php');
		}
	}
	
	
}
