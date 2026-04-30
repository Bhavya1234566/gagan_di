<script type="text/javascript">
function validform()
{
	if(document.getElementById('uname').value=='')
	{
		alert("Plz fill email");
		document.getElementById('uname').focus();
		return false;
	}
	var reg=/^([A-Za-z0-9_/-/.])+\@([A-Za-z0-9/-/.])+\.([A-Za-z0-9]{3,4})$/;
	var address=document.getElementById('uname').value;
	if(reg.test(address)==false)
	{
	alert("Please enter valid email...");
	return false;
	}
	if(document.getElementById('pass').value=='')
	{
		alert("Plz fill password");
		document.getElementById('pass').focus();
		return false;
	}
	if(document.getElementById('cpass').value=='')
	{
		alert("Fill password again");
		document.getElementById('cpass').focus();
		return false;
	}
	if(document.getElementById('gen').value=='')
	{
		alert("Select Gender");
		document.getElementById('gen').focus();
		return false;
	}
	if(document.getElementById('fname').value=='')
	{
		alert("Fill first name");
		document.getElementById('fname').focus();
		return false;
	}
	if(document.getElementById('lname').value=='')
	{
		alert("Fill last name");
		document.getElementById('lname').focus();
		return false;
	}
	if(document.getElementById('mno').value=='')
	{
		alert("Fill mobil number");
		document.getElementById('mno').focus();
		return false;
	}
	if(document.getElementById('adrs').value=='')
	{
		alert("Fill Address");
		document.getElementById('adrs').focus();
		return false;
	}
	if(document.getElementById('city').value=='')
	{
		alert("Fill City");
		document.getElementById('city').focus();
		return false;
	}
	if(document.getElementById('state').value=='')
	{
		alert("Fill State");
		document.getElementById('state').focus();
		return false;
	}
	if(document.getElementById('cntry').value=='')
	{
		alert("Fill Country");
		document.getElementById('cntry').focus();
		return false;
	}
	if(document.getElementById('ans').value=='')
	{
		alert("Give answer to the que");
		document.getElementById('ans').focus();
		return false;
	}
}
function validpass()
{
	if(document.getElementById('pass').value!='')
	{
		var len=document.getElementById('pass').value.length;
		if(len<6)
		{
		alert("Password length must be greater than or equal to 6");
		document.getElementById('pass').focus();
		return false;
		}
	}
	
}
function validcpass()
{
	if(document.getElementById('cpass').value!='')
	{
		if(document.getElementById('pass').value!=document.getElementById('cpass').value)
		{
		
			alert("Password not matched...");
			document.getElementById('cpass').focus();
			return false;
		
		}
	}
	
}
</script>