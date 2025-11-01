<option value="">--select--</option>
<?php
include("../Connection/Connection.php");
 
		$selQry="select *from tbl_place where district_id=".$_GET["did"];
		$result=($Con->query($selQry));
		while($dataopt=$result->fetch_assoc())
			{
				?>
                <option value="<?php echo $dataopt["place_id"]?>">
			   <?php echo $dataopt["place_name"]?>
                </option>
                <?php
			}
				?>