<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
$brand="";
$eid=0;
if(isset($_POST["btn_submit"]))
{
    $brand=$_POST["txt_brand"];
	$eid=$_POST["txt_eid"];
	if($eid==0)
	{
		$insQry="insert into tbl_brand(brand_name)values ('".$brand."')";
		if($Con->query($insQry))
		{
?>
			<script>
            alert ("Inserted Successfully");
            </script>
            <?php
        }
	}
	else
	{
		$UpQry="update tbl_brand set brand_name='".$brand."' where brand_id=".$eid;
		if($Con->query($UpQry))
		{
			?>
            <script>
			alert("Updated Successfully");
			window.location="Brand.php";
			</script>
            <?php
		}
	}
}
if(isset($_GET["bid"]))
{
	$delQry="delete from tbl_brand where brand_id=".$_GET["bid"];
	if($Con->query($delQry))
	{
		?>
        <script>
		alert ("Deleted Successfully");
		window.location="Brand.php";
		</script>
        <?php
	}
}
if(isset($_GET["eid"]))
{
	
	 $seledit="select * from tbl_brand where brand_id=".$_GET["eid"];
	 $editdata=$Con->query($seledit);
	 $datarow=$editdata->fetch_assoc();
	 $category=$datarow["brand_name"];
     $eid=$datarow["brand_id"];

}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<h1 align="center">Brand Registration</h1>
<form id="form1" name="form1" method="post" action="">
  <table width="248" border="1" align="center">
    <tr>
      <td width="71">Brand</td>
      <td width="113"><label for="txt_brand"></label>
      <input type="text" name="txt_brand" id="txt_brand" value="<?php echo $brand;?>"/>
         <input type="hidden" name="txt_eid" id="txt_eid" value="<?php echo $eid;?>"/>
</td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
  <h1 align="center">Brand List</h1>
  <table width="267" border="1" align="center">
    <tr>
      <td width="59">Slno</td>
      <td width="78">Brand</td>
      <td width="91">Action</td>
    </tr>
    <?php
	$selQry="select * from tbl_brand";
	$result=$Con->query($selQry);
	$i=0;
	while($data=$result->fetch_assoc())
	{$i++;
	?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data["brand_name"]?></td>
      <td><a href="Brand.php?bid=<?php echo $data["brand_id"]?>">delete</a>
      <a href="Brand.php?eid=<?php echo $data["brand_id"]?>">edit</a></td>
    </tr>
	<?php
	}
	?>
  </table>
</form>
</body>
</html>
<?php
include("Foot.php");
?>