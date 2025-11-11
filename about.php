<!-- /* The above code is a PHP script that includes a header file and displays a banner image. It also
includes a section about the restaurant, including a description and an image. It then displays a
special menu section with different categories of food items. The menu items are fetched from a
database and displayed with their title, description, price, and an option to add them to the cart.
Finally, it includes a footer file. */ -->
<?php include "header.php"; ?>
	<!-- Start header -->
	<img src="images/banner_about_us.jpg" width="100%">
	<!-- End header -->
	
	<!-- Start About -->
	<div class="about-section-box">
		<div class="container">
			<div class="row">
				<div class="col-lg-6 col-md-6 text-center">
					<div class="inner-column">
						<h1>Welcome To <span>Marathi Katta</span></h1>
						<h4>Little Story</h4>
						<p> Welcome to Marathi Katta, where culinary tradition meets modern convenience. Our journey began with a simple idea—to bring the vibrant flavors of Maharashtra to your doorstep. Just like a well-loved recipe, we've mixed technology, passion, and the essence of Maharashtra to create a digital dining experience that celebrates the heartwarming tastes of this rich culture.</p>
						<p> Join us on this flavorful adventure, and let Marathi Katta be your portal to a world of authentic Maharashtrian cuisine, where every bite tells a story of tradition and taste. </p>
						<!--<a class="btn btn-lg btn-circle btn-outline-new-white" href="#"> Comment</a> -->
					</div>
				</div>
				<div class="col-lg-6 col-md-6">
					<img src="images/images.jpg" style="height: 450px; width: 100%" class="img-fluid">
				</div>
				<div class="col-md-12">
					<div class="inner-pt">
						<p> *What We Offer*

At "Marathi Katta," we offer a diverse menu of traditional Maharashtrian delights, prepared with love and precision by our partner restaurants. From the spicy misal pav of Pune to the sweet delights of Puran Poli, our menu showcases the vibrant tapestry of this state's culinary traditions
 </p>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- End About -->
	
		
	
	<?php include "footer.php" ; ?>