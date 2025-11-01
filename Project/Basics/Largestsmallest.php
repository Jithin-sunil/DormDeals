<?php
$largest="";
$smallest="";
if(isset($_POST["btn_submit"]))
{
$n1=$_POST["txt_number1"];
$n2=$_POST["txt_number2"];
$n3=$_POST["txt_number3"];
$largest=$n1;
if($largest<$n2)
{
$largest=$n2;
$smallest=$n1;
}else
 $smallest=$n2;
 
if($largest<$n3)
{
	$largest=$n3;
}	
if($smallest>$n3)
{$smallest=$n3;
}}
?>
<html>
<body>
<form name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td width="86">Number1</td>
      <td width="98"><label for="txt_number5"></label>
      <input type="text" name="txt_number1" id="txt_number5"></td>
    </tr>
    <tr>
      <td>Number2</td>
      <td><label for="txt_number6"></label>
      <input type="text" name="txt_number2" id="txt_number6"></td>
    </tr>
    <tr>
      <td>Number3</td>
      <td><label for="txt_number7"></label>
      <input type="text" name="txt_number3" id="txt_number7"></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit"></td>
    </tr>
    <tr>
      <td>Largest</td>
      <td><?php echo $largest;?></td>
    </tr>
    <tr>
      <td>Smallest</td>
      <td><?php echo $smallest;?></td>
    </tr>
  </table>
</form>
</body>
</html>