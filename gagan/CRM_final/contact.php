<?php error_reporting('0');?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Crime Reporting System</title>
<link href="css/style.css" rel="stylesheet">
</head>
<body>

<?php include('first.php');?>
<?php include('navigation.php');?>

<?php include('slider.php');?>




<div class="main3">
<div class="main3_inner">
<?php include('left.php');?>

<div class="right1">
<form  action="contactp.php" method="post">
<table border="1" align="center" width=100%>
<tr>
<td colspan="2" align="center">Contact Us</td>
</tr>
<?php if($_GET['msg']==1){?>
<tr>
<td colspan="2" align="center" style="color:red">Successfully entered in database</td>
</tr>
<?php }?>
<tr>
<td>Name</td>
<td><input type="text" name="txtname" id="txtname" required placeholder="Enter  Name" /></td>
</tr>
<tr>
<td>Email Id</td>
<td><input type="text" name="txtem" id="txtem" required placeholder="Enter Email"  /></td>
</tr>
<tr>
<td>Contact</td>
<td><input type="text" name="txtco" id="txtco" required placeholder="Enter Contact" maxlength=10 /></td>
</tr>
<tr>
<td>Comment</td>
<td><textarea rows="10" cols="20" name="comm" required placeholder="Enter Comment" /></textarea></td>
</tr>
<tr>
<td colspan="2" align="center"><input type="submit" name="submit" value="Submit" /></td>
</tr>


</table>
</form>
</div>
<div class="clearfix"></div>
</div>
</div>

<?php include('footer.php');?>
</body>
</html>
