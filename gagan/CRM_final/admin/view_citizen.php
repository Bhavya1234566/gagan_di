<?php
error_reporting('0');
include('db.php');
$q="select * from missing";
$res=mysql_query($q);


?>

<html
><head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Crime Repporting</title>
<link href="css/style1.css" rel="stylesheet">
</head>

<body>

<div class="main21">
<div class="main21_inner">
<div class="left21">
<img src="images/logo.png" width=100>
</div>
<div class="right21"> <h1>welcome to Admin Panel</h1></div>

<div class="clearfix"></div>
</div>
</div>

<?php include('navigation.php');?>
<div class="main12">
<div class="main12_inner">


<div class="center" style="width:800px;">
<?php
  if($_GET['msg']==1){?>
  <tr>
<td colspan="2" align="center" style="color:red;">Wrong Old Password </td>
</tr>
  <?php }
?>
<h1> View Missing</h1>
<table border="1" align="center" width=100%>
<?php while($row=mysql_fetch_array($res))
	
	{?>
	
	<tr>
	<td><?php echo $row['miss_first'];?></td>
	<td><?php echo $row['miss_mid'];?></td>
	<td><?php echo $row['miss_last'];?></td>
	<td><?php echo $row['miss_age'];?></td>
	<td><?php echo $row['gander'];?></td>
	<td><?php echo $row['address'];?></td>
	<td><?php echo $row['city_name'];?></td>
	<td><?php echo $row['special_clue'];?></td>
	<td><?php echo $row['miss_date'];?></td>
	<td><img src="missingpic/<?php echo $row['miss_photo'];?>" width=50 height=50></td>

	<td><a href="deletmiss.php?c12=<?php echo $row['miss_id'];?>">Delete</a>
	</tr>
	
	<?php }?>
	</table>
</form>
</div>
</div>
</div>

<?php include('footer.php');?>

</body>
</html>