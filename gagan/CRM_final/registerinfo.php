<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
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
<form name="register" id="register" action="register.php"  method="post" enctype="multipart/form-data">
<table border="0" align="center" width=100% >
<tr>
<td colspan="2" align="center">User/registration Information</td>
</tr>
<tr>
<td>User Name</td>
<td><input type="text" name="txtuname" id="txtuname" /></td>
</tr>
<tr>
<td>Middle Name</td>
<td><input type="text" name="txtmiuname" id="txtmiuname" /></td>
</tr>
<tr>
<td>last Name</td>
<td><input type="text" name="txtlauname" id="txtlauname" /></td>
</tr>
<tr>

<tr>
<td>Gender</td>
<td><input type="radio" value="Male" id="123" name="123" />Male
<input type="radio" value="Female" id="123" name="123" />Female
</td>
</tr>
<tr>

<td>Email Address</td>
<td><input type="text" name="txtmail" id="txtmail" /></td>
</tr>

<tr>
<td>Password</td>
<td><input type="password" name="txtpassword" id="txtpassword" /></td>
</tr>
<tr>
<td>Address</td>
<td><textarea name="txtaddress" id="txtaddress" ></textarea></td>
</tr>
<tr>
<td>City</td>
<td><input type="text" name="txtcity" id="txtcity" /></td>
</tr>
<tr>
<td>Pincode</td>
<td><input type="text" name="txtpin" id="txtpin" /></td>
</tr>


<tr>
<td>Contact</td>
<td><input type="text" name="txtcon" id="txtcon" /></td>
</tr>
<tr>
<td>Your recent photo:</td>
<td><input type="file" name="photo"></td>
</tr>
<tr>
<td colspan="2" align="center"><input type="submit" name="submit" value="Login" /></td>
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
