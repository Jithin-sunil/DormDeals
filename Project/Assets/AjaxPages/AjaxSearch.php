<?php
include("../Connection/Connection.php");
session_start();

$txt = $_POST["txt"] ?? "";
$cat = (int) ($_POST["cat"] ?? 0);
$sub = (int) ($_POST["sub"] ?? 0);

$where = " WHERE 1=1 ";
if ($txt !== "") {
    $t = $Con->real_escape_string($txt);
    $where .= " AND (p.product_title LIKE '%$t%' OR p.product_description LIKE '%$t%') ";
}
if ($cat > 0)
    $where .= " AND c.category_id = $cat ";
if ($sub > 0)
    $where .= " AND s.subcategory_id = $sub ";

$selQry = "SELECT * FROM tbl_product p 
           INNER JOIN tbl_subcategory s ON p.subcategory_id = s.subcategory_id
           INNER JOIN tbl_category c ON c.category_id = s.category_id
           $where AND p.user_id != '" . $_SESSION['uid'] . "' AND p.product_status=0
           ORDER BY p.product_id DESC";
$result = $Con->query($selQry);

// Fetch wishlist
$wishlist = [];
$wishRes = $Con->query("SELECT product_id FROM tbl_wishlist WHERE user_id='" . $_SESSION["uid"] . "'");
while ($w = $wishRes->fetch_assoc()) {
    $wishlist[$w['product_id']] = true;
}

if ($result->num_rows > 0) {
    echo '<div class="container mt-4">';
    echo '<div class="row">';

    while ($data = $result->fetch_assoc()) {
        $pid = $data["product_id"];
        $inWishlist = isset($wishlist[$pid]);
        $heartColor = $inWishlist ? "red" : "#ccc";
        $heartTitle = $inWishlist ? "Remove from Wishlist" : "Add to Wishlist";

        echo '
        <div class="col-md-4 col-lg-3 mb-4">
            <div class="card shadow-sm h-100" style="border-radius:15px; overflow:hidden;">
                <div style="position:relative;">
                    <img src="../Assets/Files/ProductPhotos/' . $data["product_photo"] . '" 
                         class="card-img-top" 
                         style="height:220px; object-fit:cover;">
                    <span title="' . $heartTitle . '" 
                          onclick="toggleWishlist(' . $pid . ', this)" 
                          style="position:absolute; top:10px; right:15px; color:' . $heartColor . '; cursor:pointer; font-size:24px;">
                          ❤
                    </span>
                </div>
                <div class="card-body text-center">
                    <h5 class="card-title" style="font-weight:600;">' . $data["product_title"] . '</h5>
                    <p class="card-text text-muted" style="font-size:0.9em;">' . substr($data["product_description"], 0, 60) . '...</p>
                    <p class="mb-1"><strong>₹' . number_format($data["product_price"], 2) . '</strong></p>
                    <p style="font-size:0.85em; color:#777;">' . $data["category_name"] . ' > ' . $data["subcategory_name"] . '</p>
                    <div class="d-grid gap-2 mt-3">
                        <a href="ViewMore.php?pid=' . $pid . '" class="btn btn-outline-primary btn-sm">👁️ View More</a>
                        <button onclick="addCart(' . $pid . ')" class="btn btn-success btn-sm">🛒 Add to Cart</button>
                    </div>
                </div>
            </div>
        </div>';
    }

    echo '</div></div>';
} else {
    echo '<div class="text-center mt-5">
            <i class="far fa-frown" style="font-size:3em; color:#bbb;"></i>
            <p class="mt-3 text-muted">No products found.</p>
          </div>';
}
?>