<?php
include("../Connection/Connection.php");
session_start();


$uid = $_SESSION['uid'];
$pid = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($pid > 0){
    // Delete the product from wishlist
    $delQry = "DELETE FROM tbl_wishlist WHERE user_id='$uid' AND product_id='$pid'";
    if($Con->query($delQry)){
        echo "Removed";
    }else{
        echo "Error";
    }
}else{
    echo "Invalid ID";
}
?>
