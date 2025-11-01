<option value="">--select--</option>
<?php
include("../Connection/Connection.php");
 
		$selQry="select *from tbl_subcategory where category_id=".$_GET["did"];
		$result=($Con->query($selQry));
		while($dataopt=$result->fetch_assoc())
			{
				?>
                <option value="<?php echo $dataopt["subcategory_id"]?>">
			   <?php echo $dataopt["subcategory_name"]?>
                </option>
                <?php
			}
				?>