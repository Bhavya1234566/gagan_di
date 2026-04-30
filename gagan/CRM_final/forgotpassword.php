<?php
error_reporting('0');
include_once('welcome.php');
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>
<body>
<form name="forgot" id="forgot" action="forgot.php" method="post">
<table  border="1" align="center" width="50%">
<tr>
<td colspan="2" align="center">Forgot Password</td>
</tr>
<tr>
<td>Email Address</td>
<td><input type="text" name="txtmail" id="txtmail" /></td>
</tr>
<tr>
<td colspan="2" align="center"><input type="submit" name="submit" value="Send" /></td>
</tr>

</table>
</form>
</body>
</html>
