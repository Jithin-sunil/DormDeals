<?php
include("../Assets/Connection/Connection.php");
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
	<title>Dorm Deals</title>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="description" content="Course Project">
	<meta name="viewport" content="width=device-width , initial-scale=1">
	<link rel="stylesheet" type="text/css" href="../Assets/Templates/Main/styles/bootstrap4/bootstrap.min.css">
	<link href="../Assets/Templates/Main/plugins/fontawesome-free-5.0.1/css/fontawesome-all.css" rel="stylesheet"
		type="text/css">
	<link rel="stylesheet" type="text/css" href="../Assets/Templates/Main/plugins/OwlCarousel2-2.2.1/owl.carousel.css">
	<link rel="stylesheet" type="text/css"
		href="../Assets/Templates/Main/plugins/OwlCarousel2-2.2.1/owl.theme.default.css">
	<link rel="stylesheet" type="text/css" href="../Assets/Templates/Main/plugins/OwlCarousel2-2.2.1/animate.css">
	<link rel="stylesheet" type="text/css" href="../Assets/Templates/Main/styles/main_styles.css">
	<link rel="stylesheet" type="text/css" href="../Assets/Templates/Main/styles/responsive.css">

	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity=""
		crossorigin="anonymous">
	<style>

	</style>
</head>
<style>
	@media only screen and (max-width: 1380px) {
		.header_content {
			width: calc(100% - 0px);
		}
	}
</style>

<body>

	<div class="super_container">

		<!-- Header -->

		<header class="header d-flex flex-row">
			<div class="header_content d-flex flex-row align-items-center">
				<!-- Logo -->
				<div class="logo_container">
					<div class="logo">
						<img src="../Assets/Templates/Main/images/newlogo.png" alt="" width="250">

					</div>
				</div>

				<!-- Main Navigation -->
				<!-- Make sure Font Awesome is loaded -->
				<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

				<nav class="main_nav_container">
					<div class="main_nav">
						<ul class="main_nav_list">

							<!-- Home -->
							<li class="main_nav_item">
								<a href="HomePage.php">
									Home
								</a>
							</li>

							<!-- Products -->
							<li class="main_nav_item">
								<a href="Product.php">
									Add Product
								</a>
							</li>



							<!-- View Booking -->
							<li class="main_nav_item">
								<a href="ViewBooking.php">
									View Booking
								</a>
							</li>

							<!-- My Booking -->
							<li class="main_nav_item">
								<a href="MyBooking.php">
									My Booking
								</a>
							</li>



							<!-- Profile -->
							<li class="main_nav_item">
								<a href="MyProfile.php">
									<i class="fa-solid fa-user"></i>
								</a>
							</li>

							<!-- Search -->
							<li class="main_nav_item">
								<a href="ViewProduct.php">
									<i class="fa-solid fa-magnifying-glass"></i>
								</a>
							</li>

							<!-- Cart -->
							<li class="main_nav_item">
								<a href="Cart.php">
									<i class="fa-solid fa-cart-shopping"></i>
								</a>
							</li>

							<!-- Logout -->
							<li class="main_nav_item">
								<a href="../Guest/Logout.php">
									<i class="fa-solid fa-right-from-bracket"></i>
								</a>
							</li>

						</ul>
					</div>
				</nav>

			</div>




		</header>

		<!-- Menu -->

		<!-- Home -->

		<div class="home">

			<!-- Hero Slider -->
			<div class="hero_slider_container">
				<div class="hero_slider owl-carousel">

					<!-- Hero Slide -->
					<div class="hero_slide">
						<div class="hero_slide_background"
							style="background-image:url(../Assets/Templates/Main/images/event_20.jpg)"></div>
						<div class="hero_slide_container d-flex flex-column align-items-center justify-content-center">
							<div class="hero_slide_content text-center">
								<h1 data-animation-in="fadeInUp" data-animation-out="animate-out fadeOut">Get your
									<span>Interests</span> today!
								</h1>
							</div>
						</div>
					</div>

					<!-- Hero Slide -->
					<div class="hero_slide">
						<div class="hero_slide_background"
							style="background-image:url(../Assets/Templates/Main/images/dress.jpg)"></div>
						<div class="hero_slide_container d-flex flex-column align-items-center justify-content-center">
							<div class="hero_slide_content text-center">
								<h1 data-animation-in="fadeInUp" data-animation-out="animate-out fadeOut">Built for
									<span>Students..</span>
								</h1>
							</div>
						</div>
					</div>
					<!-- Hero Slide -->
					<div class="hero_slide">
						<div class="hero_slide_background"
							style="background-image:url(../Assets/Templates/Main/images/cos1.jpg)"></div>
						<div class="hero_slide_container d-flex flex-column align-items-center justify-content-center">
							<div class="hero_slide_content text-center">
								<h1 data-animation-in="fadeInUp" data-animation-out="animate-out fadeOut">Powered By
									<span>Students..</span>
								</h1>
							</div>
						</div>
					</div>
					<!-- Hero Slide -->
					<div class="hero_slide">
						<div class="hero_slide_background"
							style="background-image:url(../Assets/Templates/Main/images/gadg.jpg)"></div>
						<div class="hero_slide_container d-flex flex-column align-items-center justify-content-center">
							<div class="hero_slide_content text-center">
								<h1 data-animation-in="fadeInUp" data-animation-out="animate-out fadeOut">
									Buy, Sell, and Save –. All in One Place.
								</h1>
							</div>
						</div>
					</div>
					<!-- Hero Slide -->
					<div class="hero_slide">
						<div class="hero_slide_background"
							style="background-image:url(../Assets/Templates/Main/images/foot.jpg)"></div>
						<div class="hero_slide_container d-flex flex-column align-items-center justify-content-center">
							<div class="hero_slide_content text-center">
								<h1 data-animation-in="fadeInUp" data-animation-out="animate-out fadeOut">
									Fast, free, and 100% student-friendly.
								</h1>
							</div>
						</div>
					</div>

				</div>

				<div class="hero_slider_left hero_slider_nav trans_200"><span class="trans_200">prev</span></div>
				<div class="hero_slider_right hero_slider_nav trans_200"><span class="trans_200">next</span></div>
			</div>

		</div>

		<div class="hero_boxes">
			<div class="hero_boxes_inner">
				<div class="container">
					<div class="row">

						<div class="col-lg-4 hero_box_col">
							<div class="hero_box d-flex flex-row align-items-center justify-content-start">
								<img src="../Assets/Templates/Main/images/earth-globe.svg" class="svg" alt="">
								<div class="hero_box_content">
									<h2 class="hero_box_title">Buy Products</h2>
									<a href="ViewProduct.php" class="hero_box_link">view more</a>
								</div>
							</div>
						</div>

						<div class="col-lg-4 hero_box_col">
							<div class="hero_box d-flex flex-row align-items-center justify-content-start">
								<img src="../Assets/Templates/Main/images/books.svg" class="svg" alt="">
								<div class="hero_box_content">
									<h2 class="hero_box_title">Sell Products</h2>
									<a href="Product.php" class="hero_box_link">view more</a>
								</div>
							</div>
						</div>

						<div class="col-lg-4 hero_box_col">
							<div class="hero_box d-flex flex-row align-items-center justify-content-start">
								<img src="../Assets/Templates/Main/images/professor.svg" class="svg" alt="">
								<div class="hero_box_content">
									<h2 class="hero_box_title">LOG OUT</h2>
									<a href="../Guest/LogOut.php" class="hero_box_link">view more</a>
								</div>
							</div>
						</div>

					</div>
				</div>
			</div>
		</div>

		<!-- Popular -->

		<div class="popular page_section">
			<div class="container">
				<div class="row">
					<div class="col">
						<div class="section_title text-center">
							<h1>Products</h1>
						</div>
					</div>
				</div>

				<div class="row course_boxes">
					<?php
					$i = 0;
					$selQry = "SELECT * 
                       FROM tbl_product p
                       INNER JOIN tbl_subcategory s ON p.subcategory_id = s.subcategory_id
                       INNER JOIN tbl_category c ON s.category_id = c.category_id
					   WHERE p.user_id != " . $_SESSION['uid'] . " and p.product_status='0'
                       ORDER BY p.product_id DESC LIMIT 6";
					$res = $Con->query($selQry);
					while ($data = $res->fetch_assoc()) {
						$i++;
						?>
						<!-- Product Card -->
						<div class="col-lg-4 course_box">
							<div class="card">
								<img class="card-img-top mx-auto d-block"
									src="../Assets/Files/ProductPhotos/<?php echo $data['product_photo']; ?>"
									alt="<?php echo $data['product_title']; ?>"
									style="width:100%; height:250px; object-fit:contain; padding:10px;">


								<div class="card-body text-center">
									<div class="card-title">
										<a href="ViewMore.php?pid=<?php echo $data['product_id']; ?>">
											<?php echo $data['product_title']; ?>
										</a>
									</div>
									<div class="card-text">
										<?php echo substr($data['product_description'], 0, 100); ?>...
									</div>
								</div>

								<div class="price_box d-flex flex-row align-items-center">

									<div class="course_author_name">
										<?php echo $data['category_name']; ?>
										<span>
											<?php echo $data['subcategory_name']; ?>
										</span>
									</div>
									<div class="course_price d-flex flex-column align-items-center justify-content-center">
										<span>₹
											<?php echo $data['product_price']; ?>
										</span>
									</div>
								</div>

								<div class="text-center p-2">
									<a href="ViewMore.php?pid=<?php echo $data['product_id']; ?>"
										class="btn btn-info btn-sm">ViewMore</a>
									<button type="button" onclick="addCart('<?php echo $data['product_id']; ?>')"
										class="btn btn-success btn-sm">Add to Cart</button>
								</div>
							</div>
						</div>
						<?php
					}
					if ($i == 0) {
						echo "<p style='text-align:center; width:100%; color:#666;'>No products available</p>";
					}
					?>
				</div>
			</div>
		</div>
		<!-- Register -->

		<div class="register">

			<div class="container-fluid">

				<div class="row ">
					<div class="col">



						<!-- Services -->

						<div class="services page_section">

							<div class="container">
								<div class="row">
									<div class="col">
										<div class="section_title text-center">
											<h1>Our Facilities</h1>
										</div>
									</div>
								</div>

								<div class="row services_row">

									<div
										class="col-lg-4 service_item text-left d-flex flex-column align-items-start justify-content-start">
										<div class="icon_container d-flex flex-column justify-content-end">
											<img src="../Assets/Templates/Main/images/earth-globe.svg" alt="">
										</div>
										<h3>Sell Poructs</h3>
										<p>Easily showcase and sell your products online with a seamless shopping
											experience for your
											customers.</p>
									</div>

									<div
										class="col-lg-4 service_item text-left d-flex flex-column align-items-start justify-content-start">
										<div class="icon_container d-flex flex-column justify-content-end">
											<img src="../Assets/Templates/Main/images/exam.svg" alt="">
										</div>
										<h3>Buy Products</h3>
										<p>"Discover and purchase high-quality products with just a few clicks."</p>
									</div>

									<div
										class="col-lg-4 service_item text-left d-flex flex-column align-items-start justify-content-start">
										<div class="icon_container d-flex flex-column justify-content-end">
											<img src="../Assets/Templates/Main/images/books.svg" alt="">
										</div>
										<h3>Search Products</h3>
										<p>"Quickly find exactly what you’re looking for with our smart product search."
										</p>
									</div>

									<div
										class="col-lg-4 service_item text-left d-flex flex-column align-items-start justify-content-start">
										<div class="icon_container d-flex flex-column justify-content-end">
											<img src="../Assets/Templates/Main/images/professor.svg" alt="">
										</div>
										<h3>Space for students</h3>
										<p> "A safe and easy marketplace where students can buy and sell products within
											their
											community."</p>
									</div>

									<div
										class="col-lg-4 service_item text-left d-flex flex-column align-items-start justify-content-start">
										<div class="icon_container d-flex flex-column justify-content-end">
											<img src="../Assets/Templates/Main/images/blackboard.svg" alt="">
										</div>
										<h3>Safe and Secure</h3>
										<p>"We provide a simple, secure, and student-friendly platform to buy and sell
											products with
											ease."</p>
									</div>

								</div>
							</div>
						</div>

						<!-- Testimonials -->

						<div class="testimonials page_section">
							<!-- <div class="testimonials_background" style="background-image:url(images/testimonials_background.jpg)"></div> -->
							<div class="testimonials_background_container prlx_parent">
								<div class="testimonials_background prlx"
									style="background-image:url(../Assets/Templates/Main/images/stud.jpg)"></div>
							</div>
							<div class="container">

								<div class="row">
									<div class="col">
										<div class="section_title text-center">
											<h1>What our users say</h1>
										</div>
									</div>
								</div>

								<div class="row">
									<div class="col-lg-10 offset-lg-1">

										<div class="testimonials_slider_container">

											<!-- Testimonials Slider -->
											<div class="owl-carousel owl-theme testimonials_slider">

												<!-- Testimonials Item -->
												<div class="owl-item">
													<div class="testimonials_item text-center">
														<div class="quote">“</div>
														<p class="testimonials_text">"This platform makes buying and
															selling with other
															students so easy and trustworthy."</p>
														<div class="testimonial_user">
															<div class="testimonial_image mx-auto">
																<img src="../Assets/Templates/Main/images/jamess.jpg"
																	alt="">
															</div>
															<div class="testimonial_name">James Cooper</div>
														</div>
													</div>
												</div>

												<!-- Testimonials Item -->
												<div class="owl-item">
													<div class="testimonials_item text-center">
														<div class="quote">“</div>
														<p class="testimonials_text">"Selling my old textbooks here was
															quick, simple,
															and stress-free."</p>
														<div class="testimonial_user">
															<div class="testimonial_image mx-auto">
																<img src="../Assets/Templates/Main/images/book.jpg"
																	alt="">
															</div>
															<div class="testimonial_name">Gayathri</div>
														</div>
													</div>
												</div>

												<!-- Testimonials Item -->
												<div class="owl-item">
													<div class="testimonials_item text-center">
														<div class="quote">“</div>
														<p class="testimonials_text">"I found exactly what I needed at a
															great price
															from a fellow student."</p>
														<div class="testimonial_user">
															<div class="testimonial_image mx-auto">
																<img src="../Assets/Templates/Main/images/arun.jpg"
																	alt="">
															</div>
															<div class="testimonial_name">Arun</div>
														</div>
													</div>
												</div>

											</div>

										</div>
									</div>
								</div>

							</div>
						</div>

						<!-- Events -->


						<!-- Footer -->

						<footer class="footer">
							<div class="container">

								<!-- Footer Content -->

								<div class="footer_content">
									<div class="row">

										<!-- Footer Column - About -->
										<div class="col-lg-3 footer_col">

											<!-- Logo -->
											<div class="logo_container">
												<div class="logo">
													<img src="../Assets/Templates/Main/images/logo3.jpeg" alt=""
														width="200">

												</div>
											</div>

											<p class="footer_about_text">"A marketplace made by students, for students —
												buy, sell, and
												save together."</p>

										</div>

										<!-- Footer Column - Menu -->

										<div class="col-lg-3 footer_col">
											<div class="footer_column_title">Menu</div>
											<div class="footer_column_content">
												<ul>
													<li class="footer_list_item"><a href="#">Home</a></li>
													<li class="footer_list_item"><a href="#">About Us</a></li>
													<li class="footer_list_item"><a href="courses.html">Courses</a></li>
													<li class="footer_list_item"><a href="news.html">News</a></li>
													<li class="footer_list_item"><a href="contact.html">Contact</a></li>
												</ul>
											</div>
										</div>

										<!-- Footer Column - Usefull Links -->

										<div class="col-lg-3 footer_col">
											<div class="footer_column_title">Usefull Links</div>
											<div class="footer_column_content">
												<ul>
													<li class="footer_list_item"><a href="#">Testimonials</a></li>
													<li class="footer_list_item"><a href="#">FAQ</a></li>
													<li class="footer_list_item"><a href="#">Community</a></li>
													<li class="footer_list_item"><a href="#">Campus Pictures</a></li>
													<li class="footer_list_item"><a href="#">Tuitions</a></li>
												</ul>
											</div>
										</div>

										<!-- Footer Column - Contact -->

										<div class="col-lg-3 footer_col">
											<div class="footer_column_title">Contact</div>
											<div class="footer_column_content">
												<ul>

													<li class="footer_contact_item">
														<div class="footer_contact_icon">
															<img src="../Assets/Templates/Main/images/smartphone.svg"
																alt="https://www.flaticon.com/authors/lucy-g">
														</div>
														+91 9207301985
													</li>
													<li class="footer_contact_item">
														<div class="footer_contact_icon">
															<img src="../Assets/Templates/Main/images/envelope.svg"
																alt="https://www.flaticon.com/authors/lucy-g">
														</div>dormdeals@gmail.com
													</li>
												</ul>
											</div>
										</div>

									</div>
								</div>

								<!-- Footer Copyright -->

								<div class="footer_bar d-flex flex-column flex-sm-row align-items-center">
									<div class="footer_copyright">
										<span><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
											Copyright &copy;
											<script>document.write(new Date().getFullYear());</script> All rights
											reserved | This
											template is made with <i class="fa fa-heart" aria-hidden="true"></i> by <a
												href="https://colorlib.com" target="_blank">Colorlib</a>
											<!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
										</span>
									</div>
									<div class="footer_social ml-sm-auto">
										<ul class="menu_social">
											<li class="menu_social_item"><a href="#"><i
														class="fab fa-pinterest"></i></a></li>
											<li class="menu_social_item"><a href="#"><i
														class="fab fa-linkedin-in"></i></a></li>
											<li class="menu_social_item"><a href="#"><i
														class="fab fa-instagram"></i></a></li>
											<li class="menu_social_item"><a href="#"><i
														class="fab fa-facebook-f"></i></a></li>
											<li class="menu_social_item"><a href="#"><i class="fab fa-twitter"></i></a>
											</li>
										</ul>
									</div>
								</div>

							</div>
						</footer>

					</div>

					<script src="../Assets/Templates/Main/js/jquery-3.2.1.min.js"></script>
					<script src="../Assets/Templates/Main/styles/bootstrap4/popper.js"></script>
					<script src="../Assets/Templates/Main/styles/bootstrap4/bootstrap.min.js"></script>
					<script src="../Assets/Templates/Main/plugins/greensock/TweenMax.min.js"></script>
					<script src="../Assets/Templates/Main/plugins/greensock/TimelineMax.min.js"></script>
					<script src="../Assets/Templates/Main/plugins/scrollmagic/ScrollMagic.min.js"></script>
					<script src="../Assets/Templates/Main/plugins/greensock/animation.gsap.min.js"></script>
					<script src="../Assets/Templates/Main/plugins/greensock/ScrollToPlugin.min.js"></script>
					<script src="../Assets/Templates/Main/plugins/OwlCarousel2-2.2.1/owl.carousel.js"></script>
					<script src="../Assets/Templates/Main/plugins/scrollTo/jquery.scrollTo.min.js"></script>
					<script src="../Assets/Templates/Main/plugins/easing/easing.js"></script>
					<script src="../Assets/Templates/Main/js/custom.js"></script>
					<script>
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
					</script>

</body>

</html>