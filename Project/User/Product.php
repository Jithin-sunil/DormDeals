<?php
include ("../Assets/Connection/Connection.php");
include("Head.php");
session_start();
$eid=0;
$title="";
$description="";
$photo="";
$type="";
$price="";
$category="";
$subcategory="";
if(isset($_POST["btn_submit"]))
{
	$title=$_POST["txt_title"];
	$description=$_POST["txt_description"];  
	$photo=$_FILES["file_photo"]["name"];
	$tempphoto=$_FILES["file_photo"]["tmp_name"];
	move_uploaded_file($tempphoto,"../Assets/Files/ProductPhotos/".$photo);
	$type=$_POST["sel_type"];
	$price=$_POST["txt_price"];
	$category=$_POST["sel_category"];
	$subcategory=$_POST["sel_subcategory"];
	if($eid==0)
	{
		$insQry="insert into tbl_product(product_title,product_description,product_photo,product_type,product_price,subcategory_id,user_id)values('".$title."','".$description."','".$photo."','".$type."','".$price."','".$subcategory."','".$_SESSION['uid']."')";
		if($Con->query($insQry))
		{
			?>
			<script>
				alert ("Inserted Successfully");
				window.location="Product.php";
			</script>
            <?php
		}
	}
}

if(isset($_GET["did"]))
{
	$delQry="delete from tbl_product where product_id=".$_GET["did"];
	if($Con->query($delQry))
	{
		?>
		<script>
		alert ("Deleted Successfully");
		window.location="Product.php";
		</script>
		<?php
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Product</title>
<style>
	body {
		font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #7ac2abff;		margin: 0;
		padding: 0;
	}
 .footer_content, .footer_content a,
        .footer_column_title, .footer_about_text,
        .footer_contact_item, .footer_bar, .footer_bar a {
            color: black !important;
        }
	h1 {
		text-align: center;
		color: #333;
		margin-top: 30px;
	}

	form {
		background-color: #fff;
		padding: 30px;
		border-radius: 10px;
		width: 700px;
		margin: auto;
		box-shadow: 0 0 10px rgba(0,0,0,0.1);
	}

	table {
		width: 100%;
		border-collapse: collapse;
		margin-top: 20px;
	}

	table td {
		padding: 10px;
	}

	table td:first-child {
		width: 30%;
		font-weight: bold;
	}

	input[type="text"],
	select,
	textarea {
		width: 100%;
		padding: 8px;
		border: 1px solid #ccc;
		border-radius: 5px;
	}

	input[type="file"] {
		border: none;
	}

	input[type="submit"] {
		background-color: #28a745;
		color: white;
		padding: 10px 20px;
		border: none;
		border-radius: 5px;
		cursor: pointer;
		font-size: 16px;
	}

	input[type="submit"]:hover {
		background-color: #218838;
	}

	.product-table {
		margin: 40px auto;
		width: 95%;
		border-collapse: collapse;
		background-color: #fff;
		box-shadow: 0 0 10px rgba(0,0,0,0.1);
	}

	.product-table th, .product-table td {
		padding: 12px;
		border: 1px solid #ddd;
		text-align: center;
	}

	.product-table th {
		background-color: #007bff;
		color: white;
	}

	.product-table img {
		width: 80px;
		height: 80px;
		object-fit: cover;
		border-radius: 5px;
	}

	a {
		text-decoration: none;
		color: #007bff;
		margin: 0 5px;
	}

	a:hover {
		text-decoration: underline;
	}
</style>
</head>

<body>
<h1>Add Product</h1>
<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
  <table>
    <tr>
      <td>Title</td>
      <td><input type="text" name="txt_title" id="txt_title" /></td>
    </tr>
    <tr>
      <td>Description</td>
      <td><textarea name="txt_description" id="txt_description" cols="45" rows="5"></textarea></td>
    </tr>
    <tr>
      <td>Photo</td>
      <td><input type="file" name="file_photo" id="file_photo" /></td>
    </tr>
    <tr>
      <td>Type</td>
      <td>
        <select name="sel_type" id="sel_type" onChange="getType(this.value)">
          <option value="">--select--</option>
          <?php
          $selQry="select *from tbl_type ";
          $result=($Con->query($selQry));
          while($dataopt=$result->fetch_assoc())
          {
              ?>
              <option value="<?php echo $dataopt["type_id"]?>">
              <?php echo $dataopt["type_name"]?>
              </option>
              <?php
          }
          ?>  
        </select>
      </td>
    </tr>
    <tr>
      <td>Price</td>
      <td><input type="text" name="txt_price" id="txt_price" /></td>
    </tr>
    <tr>
      <td>Category</td>
      <td>
        <select name="sel_category" id="sel_category" onChange="getSubcategory(this.value)">
          <option value="">--select--</option>
          <?php
          $selQry="select *from tbl_category ";
          $result=($Con->query($selQry));
          while($dataopt=$result->fetch_assoc())
          {
              ?>
              <option value="<?php echo $dataopt["category_id"]?>">
              <?php echo $dataopt["category_name"]?>
              </option>
              <?php
          }
          ?>  
        </select>
      </td>
    </tr>
    <tr>
      <td>Subcategory</td>
      <td>
        <select name="sel_subcategory" id="sel_subcategory">
          <option value="">--select--</option>
        </select>
      </td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
</form>

<h1>Products</h1>
<table class="product-table">
  <tr>
    <th>Slno</th>
    <th>Title</th>
    <th>Description</th>
    <th>Photo</th>
    <th>Price</th>
    <th>Category</th>
    <th>Subcategory</th>
    <th>Action</th>
  </tr>
  <?php
  $selQry="select * from tbl_product p 
           INNER JOIN tbl_subcategory s on p.subcategory_id = s.subcategory_id 
           INNER JOIN tbl_category c on c.category_id= s.category_id 
           where p.user_id = ".$_SESSION['uid'];
  $result=$Con->query($selQry);
  $i=0;
  while($data=$result->fetch_assoc())
  {
      $i++;
  ?>
  <tr>
    <td><?php echo $i?></td>
    <td><?php echo $data["product_title"]?></td>
    <td><?php echo $data["product_description"]?></td>
    <td><img src="../Assets/Files/ProductPhotos/<?php echo $data["product_photo"]?>" alt="Product Image" /></td>
    <td><?php echo $data["product_price"]?></td>
    <td><?php echo $data["category_name"]?></td>
    <td><?php echo $data["subcategory_name"]?></td>
   <td>
  <?php if ($data["product_status"] == 1) { ?>
      <span class="badge bg-danger">
        <i class="bi bi-x-circle-fill"></i> Sold
      </span>
  <?php } else { ?>
      <a href="Product.php?did=<?php echo $data["product_id"]?>" class="btn btn-sm btn-danger">
        <i class="bi bi-trash-fill"></i> Delete
      </a>
      <a href="Gallery.php?pid=<?php echo $data["product_id"]?>" class="btn btn-sm btn-primary">
        <i class="bi bi-images"></i> Gallery
      </a>
  <?php } ?>
</td>

  </tr>
  <?php
  }
  ?>
</table>

<script src="../Assets/JQ/jQuery.js"></script>
<script>
function getSubcategory(did) {
  $.ajax({
    url: "../Assets/AjaxPages/AjaxSubcategory.php?did=" + did,
    success: function (result) {
      $("#sel_subcategory").html(result);
    }
  });
}
</script>
</body>
</html>
<?php
include("Foot.php");
?>
