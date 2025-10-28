<?php include 'partials/main.php'; ?>

<?php include 'partials/title-meta.php'; ?>

<?php include 'partials/head-css.php'; ?>

<body>
	<div class="main-page-wrapper bg-five">
		<!-- ===================================================
			Loading Transition
		==================================================== -->
		<?php include 'partials/preloader.php'; ?>


        <!-- 
		=============================================
			Sidenav
		============================================== 
		-->
        <div class="offcanvas offcanvas-end sidebar-nav" tabindex="-1" id="sideNav" aria-labelledby="staticBackdropLabel">
            <div class="offcanvas-header p0">
            	<div class="logo order-lg-0">
					<a href="index.php" class="d-flex align-items-center">
						<img src="assets/images/logo/logo_02.svg" alt="SolSight">
					</a>
				</div>
            	<button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="wrapper mt-10 h-100">
				<div class="d-flex flex-column h-100">
					<div class="sidebar-nav-item">
						<ul class="style-none">
							<li class="nav-item"><a href="index.php">Home</a></li>
							<li class="nav-item"><a href="project-details.php">Our Project</a></li>
							<li class="nav-item">
								<a class="dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">Pages</a>
								<ul class="dropdown-menu">
									<li><a href="about-us-v1.php" class="dropdown-item"><span>About Us</span></a></li>
									<li><a href="team-v1.php" class="dropdown-item"><span>Team</span></a></li>
									<li><a href="service-v1.php" class="dropdown-item"><span>Service</span></a></li>
							  </ul>
							</li>
							<li class="nav-item"><a href="blog-v3.php">News</a></li>
							<li class="nav-item"><a href="contact-v1.php">Contact us</a></li>
						</ul>
					</div>
					<div><a href="login.php" class="btn-five w-100 tran3s">Join Waitlist</a></div>
					<div class="address-block mt-50">
						<h4 class="title pb-15">Our Address</h4>
						<p>[Your Company Address]</p>
						<p>Questions? Contact us at <br><a href="tel:[Your Phone Number]">[Your Phone Number]</a></p>
					</div>
					<ul class="style-none d-flex flex-wrap w-100 justify-content-between align-items-center social-icon pt-25 mt-auto">
						<li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
                        <li><a href="#"><i class="fa-brands fa-linkedin"></i></a></li>
                        <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
					</ul>
				</div>
            </div>
        </div>


		
		<!-- 
		=============================================
			Theme Main Menu
		============================================== 
		-->
		<header class="theme-main-menu menu-style-four sticky-menu menu-overlay">
			<div class="inner-content gap-one">
				<div class="top-header position-relative">
					<div class="d-flex align-items-center justify-content-between">
						<div class="logo order-lg-0">
							<a href="index.php" class="d-flex align-items-center">
								<img src="assets/images/logo/logo_01.svg" alt="SolSight">
							</a>
						</div>
						<!-- logo -->
						<div class="right-widget ms-auto ms-lg-0 order-lg-3">
							<ul class="d-flex align-items-center style-none">
								<li class="d-none d-sm-inline-block">
									<a href="login.php" class="btn-five tran3s">Join Waitlist</a>
                                </li>
								<li class="ms-4"><button class="sidenavbtn rounded-circle tran3s" type="button" data-bs-toggle="offcanvas" data-bs-target="#sideNav" aria-controls="sideNav"><i class="fa-sharp fa-light fa-bars-filter"></i></button></li>
							</ul>
						</div>
					</div>
				</div> <!--/.top-header-->
			</div> <!-- /.inner-content -->
		</header> 
		<!-- /.theme-main-menu -->



		<!--
		=====================================================
			Hero Banner
		=====================================================
		-->
		<div class="hero-banner-eight position-relative pt-225 xl-pt-150 lg-pt-100 pb-100 lg-pb-50">
			<div class="container">
				<div class="row">
					<div class="col-xl-8 col-lg-10 m-auto text-center">
						<h1 class="hero-heading font-Montserrat" data-aos="fade-up" data-aos-duration="1200">
                            <span>Vision,</span>
                            <span class="position-relative">
                                Shared
								<img src="assets/images/icon/smile.svg" alt="" class="shapes smile_icon">
                                <img src="assets/images/shape/shape_78.png" alt="" class="shapes shape_01">
                            </span>
                            <img src="assets/images/shape/shape_61.svg" alt="" class="shape shape_02">
                            <span>.</span>
                        </h1>
						<p class="text-lg mt-45 lg-mt-30 mb-65 lg-mb-40" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="100">
                            SolSight empowers blind and visually impaired individuals to live more independently through instant, live video assistance from compassionate volunteers.
                        </p>
						<div class="d-sm-flex justify-content-center" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="200">
							<a href="login.php" class="btn-five mb-15 me-4">Join Waitlist</a>
							<a href="project-details.php" class="btn-six mb-15">Learn More</a>
						</div>
					</div>
				</div>
			</div>
			<img src="assets/images/shape/shape_62.svg" alt="" class="shapes shape_03">
			<img src="assets/images/shape/shape_63.svg" alt="" class="shapes shape_04">
			<img src="assets/images/shape/shape_64.svg" alt="" class="shapes shape_05">
		</div>
		<!-- /.hero-banner-eight -->



		<!--
		=====================================================
			Text Feature One
		=====================================================
		-->
		<div class="text-feature-one mt-120 xl-mt-100">
			<div class="container">
				<div class="row align-items-center">
					<div class="col-lg-6" data-aos="fade-right" data-aos-duration="1200">
						<div class="title-one mb-35 lg-mb-20">
							<h2>What is SolSight?</h2>
						</div>
						<p class="fs-24 pe-xxl-5">
                            SolSight is a free mobile app that connects visually impaired users with sighted volunteers for live, on-demand video assistance.
                        </p>
						<p class="fs-24 pe-xxl-5 mt-20">
                            Think of it as a pair of friendly eyes, just a tap away. With a simple voice command, a user can start a video call and get immediate help with everyday tasks.
                        </p>
						<a href="about-us-v1.php" class="btn-five border-30 mt-45">About SolSight</a>
					</div>
					<div class="col-xl-5 col-lg-6 ms-auto" data-aos="fade-left" data-aos-duration="1200">
						<div class="img-holder position-relative z-1 mt-50 lg-mt-30">
							<img src="assets/images/media/img_63.jpg" alt="SolSight App" class="screen_01">
							<img src="assets/images/media/img_64.jpg" alt="User Interface" class="screen_02">
							<img src="assets/images/shape/shape_65.svg" alt="" class="shapes shape_01">
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- /.text-feature-one -->



		<!--
		=====================================================
			Feature Section Twelve
		=====================================================
		-->
		<div class="feature-section-twelve mt-150 xl-mt-120">
			<div class="container">
				<div class="row">
					<div class="col-xxl-7 col-xl-8 col-lg-6 m-auto text-center" data-aos="fade-up" data-aos-duration="1200">
						<div class="title-one mb-50 lg-mb-30">
							<h2>The Problem We Solve</h2>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-duration="1200">
						<div class="card-style-eleven text-center mt-40">
							<div class="icon d-flex align-items-center justify-content-center m-auto rounded-circle">
								<img src="assets/images/icon/icon_67.svg" alt="">
							</div>
							<h4>Daily Challenges</h4>
							<p>Simple tasks like reading labels, navigating streets, or identifying objects become major obstacles for the visually impaired.</p>
						</div>
					</div>
					<div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="100">
						<div class="card-style-eleven text-center mt-40">
							<div class="icon d-flex align-items-center justify-content-center m-auto rounded-circle">
								<img src="assets/images/icon/icon_68.svg" alt="">
							</div>
							<h4>Limited Independence</h4>
							<p>Screen readers can't describe unlabeled objects or navigate busy environments, creating dependency on others.</p>
						</div>
					</div>
					<div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="200">
						<div class="card-style-eleven text-center mt-40">
							<div class="icon d-flex align-items-center justify-content-center m-auto rounded-circle">
								<img src="assets/images/icon/icon_69.svg" alt="">
							</div>
							<h4>Social Isolation</h4>
							<p>Lack of accessible technology leads to reduced social participation and community engagement.</p>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- /.feature-section-twelve -->



		<!--
		=====================================================
			Feature Section Thirteen
		=====================================================
		-->
		<div class="fancy-feature-thirteen mt-150 xl-mt-120">
			<div class="container">
				<div class="row align-items-center">
					<div class="col-lg-6 order-lg-last">
						<div class="ps-xxl-5 ms-xxl-4" data-aos="fade-left" data-aos-duration="1200">
							<div class="title-one mb-35 lg-mb-20">
								<h2>Our Innovative Solution</h2>
							</div>
							<div class="list-style-two color-dark">
								<ul class="style-none">
									<li>
										<img src="assets/images/icon/icon_70.svg" alt="">
										<div>
											<h6>For Users</h6>
											<p>Instant help with everyday tasks through live video assistance. Completely free.</p>
										</div>
									</li>
									<li>
										<img src="assets/images/icon/icon_71.svg" alt="">
										<div>
											<h6>For Volunteers</h6>
											<p>Make a real difference while earning Solana-based tokens for your time.</p>
										</div>
									</li>
									<li>
										<img src="assets/images/icon/icon_72.svg" alt="">
										<div>
											<h6>Global Community</h6>
											<p>Connect with compassionate helpers worldwide, available 24/7.</p>
										</div>
									</li>
								</ul>
							</div>
							<a href="service-v1.php" class="btn-five border-30 mt-45">How It Works</a>
						</div>
					</div>
					<div class="col-xl-5 col-lg-6" data-aos="fade-right" data-aos-duration="1200">
						<div class="img-holder position-relative z-1 mt-50 lg-mt-30">
							<img src="assets/images/media/img_65.jpg" alt="SolSight Solution" class="main-img">
							<img src="assets/images/shape/shape_66.svg" alt="" class="shapes shape_01">
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- /.fancy-feature-thirteen -->



		<!--
		=====================================================
			Feature Section Fourteen
		=====================================================
		-->
		<div class="fancy-feature-fourteen mt-150 xl-mt-120">
			<div class="container">
				<div class="row">
					<div class="col-xxl-7 col-xl-8 col-lg-6 m-auto text-center" data-aos="fade-up" data-aos-duration="1200">
						<div class="title-one mb-60 lg-mb-30">
							<h2>How SolSight Works</h2>
						</div>
					</div>
				</div>

				<div class="row justify-content-between">
					<div class="col-xl-2 col-md-3 col-sm-6" data-aos="fade-up" data-aos-duration="1200">
						<div class="card-style-twelve text-center mt-40">
							<div class="step fw-500">01</div>
							<div class="icon m-auto">
								<img src="assets/images/icon/icon_73.svg" alt="">
							</div>
							<h4>Download & Register</h4>
							<p>Both users and volunteers download the free app and create profiles.</p>
						</div>
					</div>
					<div class="col-xl-2 col-md-3 col-sm-6" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="50">
						<div class="card-style-twelve text-center mt-40">
							<div class="step fw-500">02</div>
							<div class="icon m-auto">
								<img src="assets/images/icon/icon_74.svg" alt="">
							</div>
							<h4>Request Help</h4>
							<p>User requests assistance via simple voice command.</p>
						</div>
					</div>
					<div class="col-xl-2 col-md-3 col-sm-6" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="100">
						<div class="card-style-twelve text-center mt-40">
							<div class="step fw-500">03</div>
							<div class="icon m-auto">
								<img src="assets/images/icon/icon_75.svg" alt="">
							</div>
							<h4>Connect Instantly</h4>
							<p>App connects user with available volunteer through secure video call.</p>
						</div>
					</div>
					<div class="col-xl-2 col-md-3 col-sm-6" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="150">
						<div class="card-style-twelve text-center mt-40">
							<div class="step fw-500">04</div>
							<div class="icon m-auto">
								<img src="assets/images/icon/icon_76.svg" alt="">
							</div>
							<h4>Receive Guidance</h4>
							<p>Volunteer sees through camera and provides verbal assistance.</p>
						</div>
					</div>
					<div class="col-xl-2 col-md-3 col-sm-6" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="200">
						<div class="card-style-twelve text-center mt-40">
							<div class="step fw-500">05</div>
							<div class="icon m-auto">
								<img src="assets/images/icon/icon_77.svg" alt="">
							</div>
							<h4>Earn Rewards</h4>
							<p>Volunteers receive token rewards on Solana blockchain.</p>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- /.fancy-feature-fourteen -->



		<!--
		=====================================================
			Counter Section Two
		=====================================================
		-->
		<div class="counter-section-two mt-150 xl-mt-120">
			<div class="inner-container">
				<div class="row justify-content-between">
					<div class="col-xl-2 col-lg-3 col-sm-4" data-aos="fade-up" data-aos-duration="1200">
						<div class="counter-block-two text-center">
							<div class="main-count font-Montserrat"><span class="counter">285</span>M+</div>
							<p class="m0">Visually Impaired People Worldwide</p>
						</div>
					</div>
					<div class="col-xl-2 col-lg-3 col-sm-4" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="50">
						<div class="counter-block-two text-center">
							<div class="main-count font-Montserrat"><span class="counter">100</span>%</div>
							<p class="m0">Free for Users</p>
						</div>
					</div>
					<div class="col-xl-2 col-lg-3 col-sm-4" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="100">
						<div class="counter-block-two text-center">
							<div class="main-count font-Montserrat"><span class="counter">24</span>/7</div>
							<p class="m0">Available Assistance</p>
						</div>
					</div>
					<div class="col-xl-2 col-lg-3 col-sm-4" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="150">
						<div class="counter-block-two text-center">
							<div class="main-count font-Montserrat"><span class="counter">0</span></div>
							<p class="m0">Cost to Users</p>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- /.counter-section-two -->



		<!--
		=====================================================
			Feedback Section Five
		=====================================================
		-->
		<div class="feedback-section-five mt-150 xl-mt-120">
			<div class="container">
				<div class="row">
					<div class="col-xxl-7 col-xl-8 col-lg-6 m-auto text-center">
						<div class="title-one mb-50 lg-mb-30" data-aos="fade-up" data-aos-duration="1200">
							<h2>What People Say</h2>
						</div>
					</div>
				</div>

				<div class="row gx-xxl-5">
					<div class="col-lg-6" data-aos="fade-right" data-aos-duration="1200">
						<div class="feedback-block-five">
							<div class="icon rounded-circle d-flex align-items-center justify-content-center">
								<img src="assets/images/icon/icon_04.svg" alt="">
							</div>
							<blockquote class="font-Montserrat">
								"SolSight has given me back my independence. I can now read my own mail and navigate new places without constantly relying on family."
							</blockquote>
							<div class="d-flex align-items-center">
								<div class="name">
									<h6>Sarah Chen</h6>
									<span>SolSight User</span>
								</div>
								<ul class="style-none d-flex rating ms-auto">
									<li><i class="bi bi-star-fill"></i></li>
									<li><i class="bi bi-star-fill"></i></li>
									<li><i class="bi bi-star-fill"></i></li>
									<li><i class="bi bi-star-fill"></i></li>
									<li><i class="bi bi-star-fill"></i></li>
								</ul>
							</div>
						</div>
					</div>
					<div class="col-lg-6" data-aos="fade-left" data-aos-duration="1200">
						<div class="feedback-block-five">
							<div class="icon rounded-circle d-flex align-items-center justify-content-center">
								<img src="assets/images/icon/icon_04.svg" alt="">
							</div>
							<blockquote class="font-Montserrat">
								"As a volunteer, I'm making a real difference in people's lives while earning tokens. It's incredibly rewarding to help someone read a medicine label or find their way."
							</blockquote>
							<div class="d-flex align-items-center">
								<div class="name">
									<h6>Marcus Johnson</h6>
									<span>Volunteer</span>
								</div>
								<ul class="style-none d-flex rating ms-auto">
									<li><i class="bi bi-star-fill"></i></li>
									<li><i class="bi bi-star-fill"></i></li>
									<li><i class="bi bi-star-fill"></i></li>
									<li><i class="bi bi-star-fill"></i></li>
									<li><i class="bi bi-star-fill"></i></li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- /.feedback-section-five -->



		<!--
		=====================================================
			Fancy Banner Eight
		=====================================================
		-->
		<div class="fancy-banner-eight position-relative z-1 mt-150 xl-mt-120">
			<div class="container xl">
				<div class="row">
					<div class="col-xl-10 col-lg-10 m-auto text-center">
						<h2 class="hero-heading font-Montserrat d-flex align-items-center justify-content-center flex-wrap">
                            <span>READY TO &nbsp;</span>
                            <span class="position-relative">
                                MAKE A
								<img src="assets/images/icon/smile.svg" alt="" class="shapes smile_icon">
                                <img src="assets/images/shape/shape_78.png" alt="" class="shapes shape_01">
                            </span>
                            <img src="assets/images/shape/shape_61.svg" alt="" class="shape shape_02 me-lg-4">
                            <span>DIFFERENCE?</span>
                            <img src="assets/images/shape/shape_77.svg" alt="" class="shape shape_03 ms-lg-4">
                        </h2>
						<div class="d-sm-flex justify-content-center mt-50 lg-mt-30">
							<a href="login.php" class="btn-seventeen me-4 mb-15">Join Waitlist</a>
							<a href="contact-v1.php" class="btn-eighteen mb-15">Partner With Us</a>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- /.fancy-banner-eight -->





		<!--
		=====================================================
			Footer Two
		=====================================================
		-->
		<div class="footer-two p-30">
			<div class="bg-wrapper">
				<div class="container">
					<div class="position-relative">
						<div class="row">
							<div class="col-lg-5 me-auto">
								<div class="footer-intro mb-30 me-xxl-5 pe-xxl-4">
                                    <h3 class="text-white">Subscribe to our <span>updates.</span></h3>
									<form action="#" class="position-relative">
                                        <input type="email" placeholder="Your email address">
                                        <button class="tran3s"><img src="assets/images/icon/icon_05.svg" alt="" class="m-auto"></button>
                                    </form>
								</div>
							</div>
							<div class="col-xl-2 col-lg-3 col-6">
								<div class="footer-nav mb-40">
									<ul class="footer-nav-link style-none">
										<li><a href="about-us-v1.php">About</a></li>
										<li><a href="project-details.php">Our Project</a></li>
										<li><a href="service-v1.php">Service</a></li>
										<li><a href="blog-v3.php">News</a></li>
										<li><a href="contact-v1.php">Contact</a></li>
									</ul>
								</div>
							</div>
							<div class="col-xl-2 col-lg-3 col-6">
								<div class="footer-nav mb-40">
									<ul class="footer-nav-link style-none">
										<li><a href="team-v1.php">Team</a></li>
										<li><a href="login.php">Join Waitlist</a></li>
										<li><a href="contact-v1.php">Partner With Us</a></li>
									</ul>
									<img src="assets/images/shape/shape_18.svg" alt="" class="mt-50">
								</div>
							</div>
							<div class="col-xxl-2 col-xl-3">
								<div class="footer-contact mb-20">
									<p class="fw-500">[Your Company Address]</p>
									<a href="#" class="tel fw-500 tran3s">[Your Phone Number]</a>
									<ul class="style-none d-flex align-items-center social-icon">
										<li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
										<li><a href="#"><i class="fa-brands fa-linkedin"></i></a></li>
										<li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
									</ul>
								</div>
							</div>
						</div>
						
					</div>
				</div>
				<div class="container">
					<div class="bottom-footer">
						<div class="d-md-flex align-items-center justify-content-between">
							<div class="d-flex justify-content-center align-items-center sm-mb-20">
								<ul class="style-none d-flex justify-content-center">
									<li><a href="login.php">Waitlist</a></li>
									<li><a href="contact-v1.php">Partners</a></li>
									<li><a href="contact-v1.php">Careers</a></li>
								</ul>
								<img src="assets/images/shape/shape_19.svg" alt="" class="ms-5 d-none d-md-block">
							</div>
							<p class="copyright-text text-center m0"><span>@2024 SolSight</span> All Right Reserved</p>
						</div>
					</div>
				</div>
			</div>
		</div> <!-- /.footer-two -->




		<button class="scroll-top">
			<i class="bi bi-arrow-up-short"></i>
		</button>




		<?php include 'partials/vendor-scripts.php'; ?>
        <!-- isotop -->
		<script  src="assets/vendor/isotope.pkgd.min.js"></script>


</body>

</html>