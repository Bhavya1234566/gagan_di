<script type="text/javascript">
function vcat()
 {
 	if(document.getElementById('cname').value=='')
	{
		alert("Plz fill category");
		document.getElementById('cname').focus();
		return false;
	}
	if(document.getElementById('cfile').value=='')
	{
		alert("Select any image");
		document.getElementById('cfile').focus();
		return false;
	}
 }
 function checkcat(obj){
 //IE7,Firefox,Opera,Chrome,Safari
 if(obj=='')
 {
 }
 else
 {
  if(window.XMLHttpRequest){
   var xmlhttp=new XMLHttpRequest();
  }
  else{// code for IE6, IE5
  var  xmlhttp=new ActiveXObject("microsoft.XMLHTTP");
  }
   xmlhttp.onreadystatechange=function()
  {
  if (xmlhttp.readyState==4)
    {
    document.getElementById("chkcat").innerHTML=xmlhttp.responseText;
    }
  }
xmlhttp.open("GET","ajax1.php?q="+obj,true);
xmlhttp.send();
}
}
 
 function checkprod(obj){
 //IE7,Firefox,Opera,Chrome,Safari
 if(obj=='')
 {
 }
 else
 {
  if(window.XMLHttpRequest){
   var xmlhttp=new XMLHttpRequest();
  }
  else{// code for IE6, IE5
  var  xmlhttp=new ActiveXObject("microsoft.XMLHTTP");
  }
   xmlhttp.onreadystatechange=function()
  {
  if (xmlhttp.readyState==4)
    {
    document.getElementById("chkpro").innerHTML=xmlhttp.responseText;
    }
  }
xmlhttp.open("GET","ajax2.php?q="+obj,true);
xmlhttp.send();
}
 }
 
 function vprod()
 {
 	if(document.getElementById('cname').selectedIndex==0)
	{
		alert("Select any category");
		document.getElementById('cname').focus();
		return false;
	}
 	if(document.getElementById('pname').value=='')
	{
		alert("Plz fill Product name");
		document.getElementById('pname').focus();
		return false;
	}
	if(document.getElementById('pfile').value=='')
	{
		alert("Select any image");
		document.getElementById('pfile').focus();
		return false;
	}
	if(document.getElementById('pdesc').value=='')
	{
		alert("Give product description");
		document.getElementById('pdesc').focus();
		return false;
	}
	if(document.getElementById('cp').value=='')
	{
		alert("Fill Cost Price");
		document.getElementById('cp').focus();
		return false;
	}
	if(document.getElementById('sp').value=='')
	{
		alert("Fill Selling Price");
		document.getElementById('sp').focus();
		return false;
	}
	if(document.getElementById('quan').value=='')
	{
		alert("Fill Product Quantity");
		document.getElementById('quan').focus();
		return false;
	}
 }
 function veditprod()
 {
 if(document.getElementById('pname').value=='')
	{
		alert("Plz fill Product name");
		document.getElementById('pname').focus();
		return false;
	}
	if(document.getElementById('pfile').value=='')
	{
		alert("Select any image");
		document.getElementById('pfile').focus();
		return false;
	}
	if(document.getElementById('pdesc').value=='')
	{
		alert("Give product description");
		document.getElementById('pdesc').focus();
		return false;
	}
	if(document.getElementById('cp').value=='')
	{
		alert("Fill Cost Price");
		document.getElementById('cp').focus();
		return false;
	}
	if(document.getElementById('sp').value=='')
	{
		alert("Fill Selling Price");
		document.getElementById('sp').focus();
		return false;
	}
	if(document.getElementById('quan').value=='')
	{
		alert("Fill Product Quantity");
		document.getElementById('quan').focus();
		return false;
	}
 }
 
 
 
 </script>