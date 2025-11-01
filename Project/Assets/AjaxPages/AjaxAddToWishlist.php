<?php
include("../Connection/Connection.php");
session_start();

$pid = $_GET["id"];

$checkQry = "SELECT * FROM tbl_wishlist 
             WHERE user_id='".$_SESSION["uid"]."' 
             AND product_id='".$pid."'";
$checkRes = $Con->query($checkQry);

if($checkRes->num_rows > 0){
    $delQry = "DELETE FROM tbl_wishlist 
               WHERE user_id='".$_SESSION["uid"]."' 
               AND product_id='".$pid."'";
    if($Con->query($delQry)){
        echo "Removed";
    }else{
        echo "Failed";
    }
}else{
    $insQry = "INSERT INTO tbl_wishlist(user_id, product_id) 
               VALUES('".$_SESSION["uid"]."', '".$pid."')";
    if($Con->query($insQry)){
        echo "Added";
    }else{
        echo "Failed";
    }
}
?>
