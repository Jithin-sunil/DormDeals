<?php
include("../Assets/Connection/Connection.php");
include("Head.php");

$selQry = "SELECT p.*, s.subcategory_name, c.category_name, u.* FROM tbl_product p 
           INNER JOIN tbl_subcategory s ON p.subcategory_id = s.subcategory_id 
           INNER JOIN tbl_category c ON c.category_id = s.category_id
           INNER JOIN tbl_user u ON p.user_id = u.user_id  
           WHERE product_id='" . $_GET["pid"] . "'";

$result = $Con->query($selQry);
$data = $result->fetch_assoc();
$userId = $data['user_id'];

// Calculate average rating
$ratingQry = "SELECT AVG(rating_count) as avg_rating, COUNT(*) as total_reviews FROM tbl_rating WHERE touser_id='" . $userId . "'";
$ratingResult = $Con->query($ratingQry);
$ratingData = $ratingResult->fetch_assoc();
$avgRating = round($ratingData['avg_rating'], 1);
$totalReviews = $ratingData['total_reviews'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Product Details - Dorm Deals</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }

        .product-container,
        .seller-container,
        .reviews-container {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-bottom: 30px;
        }

        .product-gallery {
            margin-bottom: 30px;
        }

        .main-image {
            text-align: center;
            margin-bottom: 20px;
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            cursor: pointer;
        }

        .main-image img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            transition: transform 0.3s ease;
        }

        .main-image:hover img {
            transform: scale(1.02);
        }

        .main-image::after {
            content: '🔍';
            position: absolute;
            right: 10px;
            top: 10px;
            background: rgba(255, 255, 255, 0.9);
            padding: 8px;
            border-radius: 50%;
            font-size: 16px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .main-image:hover::after {
            opacity: 1;
        }

        .gallery-thumbs {
            display: flex;
            gap: 10px;
            overflow-x: auto;
            padding: 10px 0;
            scrollbar-width: thin;
            scrollbar-color: #602408ff #f0f0f0;
        }

        .gallery-thumbs::-webkit-scrollbar {
            height: 6px;
        }

        .gallery-thumbs::-webkit-scrollbar-track {
            background: #f0f0f0;
            border-radius: 3px;
        }

        .gallery-thumbs::-webkit-scrollbar-thumb {
            background-color: #602408ff;
            border-radius: 3px;
        }

        .thumb-item {
            flex: 0 0 80px;
            height: 80px;
            border-radius: 4px;
            overflow: hidden;
            cursor: pointer;
            opacity: 0.7;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .thumb-item:hover {
            opacity: 1;
        }

        .thumb-item.active {
            opacity: 1;
            border-color: #602408ff;
        }

        .thumb-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Gallery Modal */
        .gallery-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            z-index: 1000;
            padding: 20px;
            box-sizing: border-box;
        }

        .gallery-modal-content {
            position: relative;
            max-width: 1200px;
            margin: 40px auto;
            height: calc(100% - 80px);
        }

        .gallery-modal img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            display: block;
            margin: auto;
        }

        .gallery-modal .close {
            position: absolute;
            right: 20px;
            top: 20px;
            color: #fff;
            font-size: 30px;
            cursor: pointer;
            z-index: 1001;
        }

        .product-detail {
            margin-bottom: 15px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }

        .product-detail:last-child {
            border-bottom: none;
        }

        .product-detail label {
            font-weight: 600;
            color: #666;
            margin-bottom: 5px;
            display: block;
        }

        .product-detail span {
            color: #333;
            font-size: 1.1em;
        }

        .seller-profile {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .seller-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin-right: 20px;
        }

        .seller-info h2 {
            margin: 0 0 8px 0;
            color: #333;
            font-size: 1.5em;
        }

        .seller-stats {
            display: flex;
            flex-direction: column;
            gap: 8px;
            color: #666;
            font-size: 0.9em;
        }

        .seller-stats span {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .seller-stats i {
            color: #602408ff;
            width: 16px;
        }

        .rating-summary {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .rating-stars {
            color: #ffc107;
            font-size: 1.2em;
            margin-right: 10px;
        }

        .review-item {
            border-bottom: 1px solid #eee;
            padding: 20px 0;
        }

        .review-item:last-child {
            border-bottom: none;
        }

        .review-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .review-date {
            color: #888;
            font-size: 0.9em;
        }

        .review-content {
            color: #555;
            line-height: 1.5;
        }

        .section-title {
            color: #333;
            font-size: 1.5em;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #eee;
        }

        @media screen and (max-width: 768px) {
            .product-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="product-grid">
            <!-- Product Details Section -->
            <div class="product-container">
                <h2 class="section-title">Product Details</h2>
                <div class="product-gallery">
                    <div class="main-image">
                        <img src="../Assets/Files/ProductPhotos/<?php echo $data["product_photo"] ?>"
                            alt="Product Image" id="mainImage" onclick="openGallery(this.src)">
                    </div>
                    <div class="gallery-thumbs">
                        <?php
                        // Get all images for this product
                        $galleryQry = "SELECT * FROM tbl_gallery WHERE product_id='" . $_GET["pid"] . "'";
                        $galleryResult = $Con->query($galleryQry);
                        $imageCount = 1; // Start with 1 for main product image
                        ?>
                        <div class="thumb-item <?php echo isset($_GET['img']) && $_GET['img'] == 0 ? 'active' : ''; ?>"
                            onclick="changeImage('../Assets/Files/ProductPhotos/<?php echo $data["product_photo"] ?>', this)">
                            <img src="../Assets/Files/ProductPhotos/<?php echo $data["product_photo"] ?>"
                                alt="Product Image">
                        </div>
                        <?php
                        while ($galleryData = $galleryResult->fetch_assoc()) {
                            $imageCount++;
                            ?>
                            <div class="thumb-item <?php echo isset($_GET['img']) && $_GET['img'] == $imageCount ? 'active' : ''; ?>"
                                onclick="changeImage('../Assets/Files/Gallery/<?php echo $galleryData["gallery_image"] ?>', this)">
                                <img src="../Assets/Files/Gallery/<?php echo $galleryData["gallery_image"] ?>"
                                    alt="Gallery Image <?php echo $imageCount ?>">
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                </div>

                <div class="product-detail">
                    <label>Title</label>
                    <span><?php echo $data["product_title"] ?></span>
                </div>

                <div class="product-detail">
                    <label>Price</label>
                    <span>₹<?php echo number_format($data["product_price"], 2) ?></span>
                </div>

                <div class="product-detail">
                    <label>Category</label>
                    <span><?php echo $data["category_name"] ?> > <?php echo $data["subcategory_name"] ?></span>
                </div>

                <div class="product-detail">
                    <label>Description</label>
                    <span><?php echo $data["product_description"] ?></span>
                </div>

                <div class="product-detail" style="text-align:center; margin-top:20px;">
                    <a href="javascript:void(0)" onclick="addCart(<?php echo $data['product_id']; ?>)"
                        style="display:inline-block; background-color:#602408ff; color:#fff; padding:12px 25px; border-radius:8px; text-decoration:none; font-weight:600; transition:0.3s;">
                        🛒 Add to Cart
                    </a>
                </div>

            </div>

            <!-- Seller Details Section -->
            <div class="seller-container">
                <h2 class="section-title">Seller Information</h2>
                <div class="seller-profile">
                    <img src="../Assets/Files/UserPhotos/<?php echo $data["user_photo"] ?>" alt="Seller Photo"
                        class="seller-avatar">
                    <div class="seller-info">
                        <h2><?php echo $data["user_name"] ?></h2>
                        <div class="seller-stats">
                            <span><i class="fas fa-map-marker-alt"></i> <?php echo $data["user_address"] ?></span>
                        </div>
                    </div>
                </div>

                <div class="rating-summary">
                    <div style="font-size: 2em; margin-bottom: 10px;">
                        <?php echo $avgRating ?>
                        <span style="font-size: 0.5em;">out of 5</span>
                    </div>
                    <div class="rating-stars">
                        <?php
                        for ($i = 1; $i <= 5; $i++) {
                            if ($i <= $avgRating) {
                                echo '<i class="fas fa-star"></i>';
                            } elseif ($i - $avgRating < 1) {
                                echo '<i class="fas fa-star-half-alt"></i>';
                            } else {
                                echo '<i class="far fa-star"></i>';
                            }
                        }
                        ?>
                    </div>
                    <div style="color: #666;">
                        Based on <?php echo $totalReviews ?> reviews
                    </div>
                </div>

                <div class="seller-contact">
                    <div class="product-detail">
                        <label>Email</label>
                        <span><?php echo $data["user_email"] ?></span>
                    </div>
                    <div class="product-detail">
                        <label>Contact</label>
                        <span><?php echo $data["user_contact"] ?></span>
                    </div>
                    <div class="product-detail">
                        <label>District</label>
                        <span><?php echo $data["user_address"] ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reviews Section -->
        <div class="reviews-container">
            <h2 class="section-title">Ratings & Reviews</h2>
            <?php
            $selRating = "SELECT r.*, u.user_name, u.user_photo FROM tbl_rating r 
                         INNER JOIN tbl_user u ON r.fromuser_id=u.user_id 
                         WHERE r.touser_id='" . $userId . "'
                         ORDER BY r.rating_date DESC";
            $resRating = $Con->query($selRating);
            if ($resRating->num_rows > 0) {
                while ($dataRating = $resRating->fetch_assoc()) {
                    ?>
                    <div class="review-item">
                        <div class="review-header">
                            <div style="display: flex; align-items: center;">
                                <img src="../Assets/Files/UserPhotos/<?php echo $dataRating["user_photo"] ?>" alt="Reviewer"
                                    style="width: 40px; height: 40px; border-radius: 50%; margin-right: 15px;">
                                <div>
                                    <div style="font-weight: 600;"><?php echo $dataRating["user_name"] ?></div>
                                    <div class="rating-stars">
                                        <?php
                                        for ($s = 1; $s <= 5; $s++) {
                                            if ($s <= $dataRating['rating_count']) {
                                                echo '<i class="fas fa-star"></i>';
                                            } else {
                                                echo '<i class="far fa-star"></i>';
                                            }
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                            <span class="review-date"><?php echo date('M d, Y', strtotime($dataRating['rating_date'])) ?></span>
                        </div>
                        <div class="review-content">
                            <?php echo $dataRating['rating_content'] ?>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<div style="text-align: center; padding: 30px; color: #666;">
                        <i class="far fa-comment-alt" style="font-size: 3em; margin-bottom: 15px;"></i>
                        <p>No reviews yet</p>
                      </div>';
            }
            ?>
        </div>
    </div>

    <!-- Gallery Modal -->
    <div class="gallery-modal" id="galleryModal">
        <span class="close" onclick="closeGallery()">&times;</span>
        <div class="gallery-modal-content">
            <img id="modalImage" src="" alt="Gallery Image">
        </div>
    </div>


    <script src="../Assets/JQ/jQuery.js"></script>


    <script>
        // Change main image when clicking thumbnails
        function changeImage(src, thumbElement) {
            document.getElementById('mainImage').src = src;
            // Update active state of thumbnails
            document.querySelectorAll('.thumb-item').forEach(thumb => {
                thumb.classList.remove('active');
            });
            thumbElement.classList.add('active');
        }

        // Open gallery modal
        function openGallery(src) {
            const modal = document.getElementById('galleryModal');
            const modalImg = document.getElementById('modalImage');
            modal.style.display = "block";
            modalImg.src = src;

            // Close modal when clicking outside the image
            modal.addEventListener('click', function (e) {
                if (e.target === modal) {
                    closeGallery();
                }
            });

            // Handle keyboard events
            document.addEventListener('keydown', handleKeyPress);
        }



        function addCart(id) {
            $.ajax({
                url: "../Assets/AjaxPages/AjaxAddToCart.php?id=" + id,
                success: function (response) {
                    if (response.trim() === "Added to Cart") {
                        alert("✅ Added to Cart")
                    } else if (response.trim() === "Already Added to Cart") {
                        alert("⚠️ Already Added to Cart")
                    } else {
                        alert("❌ Something went wrong")
                    }
                }
            });
        }


        // Close gallery modal
        function closeGallery() {
            document.getElementById('galleryModal').style.display = "none";
            document.removeEventListener('keydown', handleKeyPress);
        }

        // Handle keyboard navigation
        function handleKeyPress(e) {
            if (e.key === "Escape") {
                closeGallery();
            } else if (e.key === "ArrowLeft") {
                navigateGallery(-1);
            } else if (e.key === "ArrowRight") {
                navigateGallery(1);
            }
        }

        // Navigate through gallery images
        function navigateGallery(direction) {
            const thumbs = document.querySelectorAll('.thumb-item');
            const currentSrc = document.getElementById('modalImage').src;
            let currentIndex = -1;

            // Find current image index
            thumbs.forEach((thumb, index) => {
                if (thumb.querySelector('img').src === currentSrc) {
                    currentIndex = index;
                }
            });

            if (currentIndex !== -1) {
                const newIndex = (currentIndex + direction + thumbs.length) % thumbs.length;
                const newSrc = thumbs[newIndex].querySelector('img').src;
                document.getElementById('modalImage').src = newSrc;
                changeImage(newSrc, thumbs[newIndex]);
            }
        }

        // Initialize first image as active if no image is selected in URL
        document.addEventListener('DOMContentLoaded', function () {
            if (!window.location.search.includes('img=')) {
                const firstThumb = document.querySelector('.thumb-item');
                if (firstThumb) {
                    firstThumb.classList.add('active');
                }
            }
        });
    </script>
</body>

</html>
<?php
include("Foot.php");
?>