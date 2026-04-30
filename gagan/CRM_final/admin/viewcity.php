<?php
error_reporting('0');
include('db.php');
$q="select * from add_city";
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

<?php
  if($_GET['msg']==1){?>
  <tr>
<td colspan="2" align="center" style="color:red;">data delete successfully </td>
</tr>
  <?php }?>
  <?php
  if($_GET['msg']==2){?>
  <tr>
<td colspan="2" align="center" style="color:red;">data Update  successfully </td>
</tr>
  <?php }?>
<div class="center">
<h1> View City</h1>
<table border="1" align="center">
<?php while($row=mysql_fetch_array($res))
	
	{?>
	
	<tr>
	<td><?php echo $row['city_id'];?></td>
	<td><?php echo $row['city_name'];?></td>
	<td><a href="updateci.php?cii=<?php echo $row['city_id'];?>">Update</a>|<a href="deleteci.php?c1=<?php echo $row['city_id'];?>">Delete</a>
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