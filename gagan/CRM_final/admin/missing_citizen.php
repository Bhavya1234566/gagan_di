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
<div class="center" style="height:600px;">
<?php
  if($_GET['ms']==1){?>
  <tr>
<td colspan="2" align="center" style="color:red;">Upload Successfully</td>
</tr>
  <?php }?>
<h1>Upload Detail of Missing Citizen</h1>
<form action="addcitizn.php" method="post" enctype="multipart/form-data">
<table>
<tr>
<td>Missing  first Name:</td><td><input type="text" placeholder="Enter Name" name="na" required></td>
</tr>
<tr>
<td>Missing  Middle Name:</td><td><input type="text" placeholder="Enter Middle Name" name="mid" required></td></tr>
<tr>
<td>Missing  last Name:</td><td><input type="text" placeholder="Enter last Name" name="la" required></td></tr>
<tr>
<tr>
<td>Missing  Date</td><td><input type="text" placeholder="Enter Date" name="date" required></td></tr>
<tr>
<tr>
<td>Missing  age:</td><td><input type="text" placeholder="Enter age" name="ag" required></td></tr>
<tr>
<td>Gender:</td><td><input type="radio" id="ma" name="ma" value="Male">Male
<input type="radio" id="ma" name="ma" value="Female">Female</td>
</tr>
<tr>
<td>
Address:</td><td><textarea placeholder="Enter Address" name="ad" required></textarea></td></tr>
<tr>
<td>City:</td><td><select name="cii">
<?php while($rrr=mysql_fetch_array($res))
{?>
<option><?php echo $rrr['city_name'];?></option>
<?php }?>
</select>
</td></tr>
<tr>
<td>Special Clue:</td><td><input type="text" placeholder="Enter Clue" name="clu" required></td></tr>
<tr><td>
Upload:</td><td><input type="file" name="fi"></td></tr>
<tr>
<td colspan="2"><div class="ab"><input type="submit" value="Add"></div></td></tr>
</table>
</form><br>
<br>
</div>
</div>
</div>

<?php include('footer.php');?>

</body>
</html>