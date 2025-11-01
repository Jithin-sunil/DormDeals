
<?php 
include("../Assets/Connection/Connection.php");
include("Head.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Search Products</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

<!-- Bootstrap -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
    font-family: 'Inter', sans-serif;
    background-color: #f0fdf4;
    color: #333;
    margin: 0;
    padding: 20px;
}

/* Filter Table */
.filter-table {
    max-width: 1200px;
    margin: auto 0 30px;
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    width: 100%;
    border-collapse: separate;
    border-spacing: 15px 10px;
}

.filter-table td label {
    font-weight: 500;
    display: block;
    margin-bottom: 5px;
}
 .footer_content, .footer_content a,
        .footer_column_title, .footer_about_text,
        .footer_contact_item, .footer_bar, .footer_bar a {
            color: black !important;
        }
.filter-table input[type="text"], 
.filter-table select {
    width: 100%;
    padding: 8px 10px;
    font-size: 14px;
    border: 1px solid #ddd;
    border-radius: 6px;
    outline: none;
    transition: border 0.3s ease;
}

.filter-table input[type="text"]:focus, 
.filter-table select:focus {
    border-color: #10b981;
    box-shadow: 0 0 0 2px rgba(16,185,129,0.15);
}

/* Product Table */
#productTable {
    width: 100%;
    max-width: 1200px;
    margin: 20px auto;
    border-collapse: collapse;
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

#productTable th, #productTable td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

#productTable th {
    background-color: #2e7175ff;
    color: #fff;
    font-weight: 600;
}

#productTable tr:hover {
    background-color: #f0fdf4;
}

.product-img {
    width: 80px;
    height: 60px;
    object-fit: cover;
    border-radius: 6px;
}

.action-btn, .wishlist-btn {
    cursor: pointer;
    border: none;
    border-radius: 6px;
    padding: 6px 10px;
    font-size: 14px;
    transition: 0.3s ease;
}

.action-btn {
    background: #3da4cdff;
    color: #fff;
}

.action-btn:hover {
    background: #6ae4f4ff;
}

.wishlist-btn {
    background: #f3f3f3;
    color: gray;
}

.wishlist-btn.active {
    color: red;
}

h1 {
    text-align: center;
    font-weight: 600;
    margin: 40px 0 20px;
    color: #111;
}

@media screen and (max-width: 768px) {
    .filter-table, #productTable {
        font-size: 12px;
    }

    .product-img {
        width: 60px;
        height: 50px;
    }
}
</style>
</head>
<body>

<h1>Search Products</h1>

<!-- Filter Panel as Table -->
<table class="filter-table">
    <tr>
        <td>
            <label for="txt_search">Search <i class="fa-solid fa-magnifying-glass"></i></label>
            <input type="text" id="txt_search" placeholder="Type to search..." onkeyup="loadProducts()" />
        </td>
        <td>
            <label for="sel_category">Category <i class="fa-solid fa-list"></i></label>
            <select id="sel_category" onchange="getSubcategory(this.value); loadProducts();">
                <option value="">-- All --</option>
                <?php
                $selQry = "select * from tbl_category";
                $resOpt = $Con->query($selQry);
                while($dataOpt = $resOpt->fetch_assoc()){
                    echo '<option value="'.$dataOpt["category_id"].'">'.$dataOpt["category_name"].'</option>';
                }
                ?>
            </select>
        </td>
        <td>
            <label for="sel_subcategory">Subcategory <i class="fa-solid fa-tags"></i></label>
            <select id="sel_subcategory" onchange="loadProducts()">
                <option value="">-- All --</option>
            </select>
        </td>
        <td>
            <label for="sel_type">Type <i class="fa-solid fa-shapes"></i></label>
            <select id="sel_type" onchange="loadProducts()">
                <option value="">-- All --</option>
                <?php
                $selQry = "select * from tbl_type";
                $resOpt = $Con->query($selQry);
                while($dataOpt = $resOpt->fetch_assoc()){
                    echo '<option value="'.$dataOpt["type_id"].'">'.$dataOpt["type_name"].'</option>';
                }
                ?>
            </select>
        </td>
    </tr>
</table>

<!-- Product Table -->
<table id="productTable">
    <thead>
        <tr>
            <!-- <th>Photo</th>
            <th>Title</th>
            <th>Description</th>
            <th>Category</th>
            <th>Subcategory</th>
            <th>Type</th>
            <th>Price</th>
            <th>Actions</th> -->
        </tr>
    </thead>
    <tbody id="productPanel">
        <!-- Filled via AJAX -->
    </tbody>
</table>

<script src="../Assets/JQ/jQuery.js"></script>
<script>
function loadProducts(){
    var txt = $("#txt_search").val();
    var cat = $("#sel_category").val();
    var sub = $("#sel_subcategory").val();
    var type = $("#sel_type").val();
    $.ajax({
        url: "../Assets/AjaxPages/ajaxSearch.php",
        method: "POST",
        data: {txt:txt, cat:cat, sub:sub, type:type},
        success: function(html){
            if(html.trim() === ""){
                $("#productPanel").html('<tr><td colspan="8" style="text-align:center;color:#999;"><i class="fa-solid fa-box-open"></i> No products found</td></tr>');
            } else {
                $("#productPanel").html(html);
            }
        }
    });
}

function getSubcategory(did){
    $.ajax({
        url: "../Assets/AjaxPages/AjaxSubcategory.php?did=" + did,
        success: function(opt){
            $("#sel_subcategory").html(opt);
            loadProducts(); 
        }
    });
}

function addCart(id){
    $.ajax({
        url: "../Assets/AjaxPages/AjaxAddToCart.php?id=" + id,
        success: function(response){
            if(response.trim() === "Added to Cart"){
                alert("✅ Added to Cart")
            }else if(response.trim() === "Already Added to Cart"){
                alert("⚠️ Already Added to Cart")
            }else{
                alert("❌ Something went wrong")
            }
        }
    });
}

function toggleWishlist(id, el) {
    $.ajax({
        url: "../Assets/AjaxPages/AjaxAddToWishlist.php?id=" + id,
        success: function(response) {
            response = response.trim();

            if (response === "Added") {
                el.style.color = "red";  // ❤️ Heart turns red
                alert("❤️ Added to Wishlist");
            } 
            else if (response === "Removed") {
                el.style.color = "#ccc"; // 🤍 Back to normal gray
                alert("🤍 Removed from Wishlist");
            } 
            else {
                alert("❌ Something went wrong");
            }
        }
    });
}

// Initial load
loadProducts();
</script>
</body>
</html>
<?php
include("Foot.php");
?>
