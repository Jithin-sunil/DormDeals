<?php
$Result="";
if(isset($_POST["btn_plus"]))
{
$n1=$_POST["txt_number1"];
$n2=$_POST["txt_number2"];
$Result=$n1+$n2;

}
if(isset($_POST["btn_minus"]))
{
$n1=$_POST["txt_number1"];
$n2=$_POST["txt_number2"];
$Result=$n1-$n2;
}	
if(isset($_POST["btn_multiple"]))
{
$n1=$_POST["txt_number1"];
$n2=$_POST["txt_number2"];
$Result=$n1*$n2;
}	
if(isset($_POST["btn_divide"]))
{
$n1=$_POST["txt_number1"];
$n2=$_POST["txt_number2"];
$Result=$n1/$n2;

}
	
?>	
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Number1</td>
      <td><label for="txt_number1"></label>
      <input type="text" name="txt_number1" id="txt_number1" /></td>
    </tr>
    <tr>
      <td>Number2</td>
      <td><label for="txt_number2"></label>
      <input type="text" name="txt_number2" id="txt_number2" /></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td><input type="submit" name="btn_plus" id="btn_plus" value="+" />
      <input type="submit" name="btn_minus" id="btn_minus" value="-" />
      <input type="submit" name="btn_multiple" id="btn_multiple" value="*" />
      <input type="submit" name="btn_divide" id="btn_divide" value="/" /></td>
    </tr>
    <tr>
      <td>Result</td>
      <td><?php echo $Result;?></td>
    </tr>
  </table>
</form>
</body>
</html>