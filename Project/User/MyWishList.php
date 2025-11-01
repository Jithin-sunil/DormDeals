<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
session_start();


$uid = $_SESSION['uid'];

// Fetch wishlist products
$selQry = "SELECT p.*, s.subcategory_name, c.category_name
           FROM tbl_wishlist w
           INNER JOIN tbl_product p ON w.product_id = p.product_id
           INNER JOIN tbl_subcategory s ON p.subcategory_id = s.subcategory_id
           INNER JOIN tbl_category c ON s.category_id = c.category_id
           WHERE w.user_id = '$uid'
           ORDER BY w.wishlist_id DESC";

$result = $Con->query($selQry);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Wishlist</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<style>
body {
    font-family: 'Inter', sans-serif;
    background-color: #f0fdf4;
    margin: 20px;
    color: #333;
}

h1 {
    text-align: center;
    margin-bottom: 30px;
}

#wishlistPanel {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 20px;
    max-width: 1200px;
    margin: auto;
}

.product-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
}

.product-card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
}

.product-info {
    padding: 15px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.product-info h3 {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 6px;
}

.product-info p {
    font-size: 13px;
    color: #555;
    margin-bottom: 10px;
    flex: 1;
}

.product-info .price {
    font-weight: 600;
    color: #10b981;
    margin-bottom: 10px;
}

.product-info .actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.product-info .actions button {
    background: #10b981;
    color: #fff;
    border: none;
    padding: 6px 12px;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.3s ease;
    font-size: 14px;
}

.product-info .actions button:hover {
    background: #059669;
}

.product-info .wishlist {
    cursor: pointer;
    font-size: 20px;
    color: red;
    transition: transform 0.2s ease;
}

.product-info .wishlist:hover {
    transform: scale(1.2);
}
</style>
</head>
<body>

<h1>My Wishlist</h1>
<div id="wishlistPanel">
<?php
if($result->num_rows > 0){
    while($data = $result->fetch_assoc()){
        $pid = $data['product_id'];
        echo '<div class="product-card">
                <img src="../Assets/Files/ProductPhotos/'.$data["product_photo"].'" alt="'.$data["product_title"].'">
                <div class="product-info">
                    <h3>'.$data["product_title"].'</h3>
                    <p>'.$data["product_description"].'</p>
                    <div class="price">₹'.$data["product_price"].'</div>
                    <div class="actions">
                        <button onclick="addCart('.$pid.')">🛒 Add to Cart</button>
                        <span class="wishlist" title="Remove from Wishlist" onclick="removeWishlist('.$pid.', this)">❤</span>
                    </div>
                    <div style="margin-top:10px;">
                        <a href="ViewMore.php?pid='.$pid.'">View More</a> | 
                        <a href="Gallery.php?pid='.$pid.'">Gallery</a>
                    </div>
                </div>
              </div>';
    }
}else{
    echo '<p style="text-align:center; width:100%; font-size:18px; color:#555;">Your wishlist is empty 😔</p>';
}
?>
</div>

<script src="../Assets/JQ/jQuery.js"></script>
<script>
function addCart(id){
    $.ajax({
        url: "../Assets/AjaxPages/AjaxAddToCart.php?id=" + id,
        success: function(response){
            if(response.trim() === "Added to Cart"){
                alert("✅ Added to Cart");
            }else if(response.trim() === "Already Added to Cart"){
                alert("⚠️ Already Added to Cart");
            }else{
                alert("❌ Something went wrong");
            }
        }
    });
}

function removeWishlist(id, el){
    $.ajax({
        url: "../Assets/AjaxPages/AjaxRemoveWishlist.php?id=" + id,
        success: function(response){
            if(response.trim() === "Removed"){
                el.closest('.product-card').remove();
                alert("🤍 Removed from Wishlist");
            }else{
                alert("❌ Something went wrong");
            }
        }
    });
}
</script>
</body>
</html>

<?php
include("Foot.php");
?>
