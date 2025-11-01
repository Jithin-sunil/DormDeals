<?php
$ServerName = "localhost";
$UserName = "root";
$Password = "";
$Database = "db_dormdeals";
$Con= mysqli_connect($ServerName,$UserName,$Password,$Database);
if(!$Con)
{
	echo "Database connection failed";
}
?>