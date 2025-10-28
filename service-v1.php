<?php include 'partials/main.php'; ?>

<?php include 'partials/title-meta.php'; ?>

<?php include 'partials/head-css.php'; ?>
<body>
	<div class="main-page-wrapper dark-bg p-30">
		<!-- ===================================================
			Loading Transition
		==================================================== -->
		<?php include 'partials/preloader.php'; ?>

		
		<!-- 
		=============================================
			Theme Main Menu
		============================================== 
		-->
		<header class="theme-main-menu menu-style-one">
			<div class="inner-content bg-wrapper bg-one border-20">
				<div class="top-header position-relative">
					<div class="d-flex align-items-center justify-content-between">
						<div class="logo order-lg-0">
							<a href="index.php" class="d-flex align-items-center">
								<img src="assets/images/logo/logo_01.svg" alt="SolSight">
							</a>
						</div>
						<div class="right-widget ms-auto ms-lg-0 me-3 me-lg-0 order-lg-3">
							<ul class="d-flex align-items-center style-none">
								<li class="d-none d-md-inline-block ms-3">
                                    <a href="login.php" class="btn-one">Join Waitlist</a>
                                </li>
							</ul>
						</div>
						<nav class="navbar navbar-expand-lg p0 order-lg-2">
							<button class="navbar-toggler d-block d-lg-none" type="button" data-bs-toggle="collapse"
								data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
								aria-label="Toggle navigation">
								<span></span>
							</button>
							<div class="collapse navbar-collapse" id="navbarNav">
								<ul class="navbar-nav align-items-lg-center">
									<li class="d-block d-lg-none"><div class="logo"><a href="index.php" class="d-block"><img src="assets/images/logo/logo_01.svg" alt="SolSight"></a></div></li>
									<li class="nav-item"><a href="index.php">Home</a></li>
									<li class="nav-item dropdown">
							        	<a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">Pages</a>
						                <ul class="dropdown-menu">
							                <li><a href="about-us-v1.php" class="dropdown-item"><span>About Us</span></a></li>
											<li><a href="team-v1.php" class="dropdown-item"><span>Team</span></a></li>
											<li><a href="service-v1.php" class="dropdown-item"><span>Service</span></a></li>
						                </ul>
						            </li>
									<li class="nav-item"><a href="project-details.php">Our Project</a></li>
									<li class="nav-item"><a href="blog-v3.php">News</a></li>
									<li class="nav-item"><a href="contact-v1.php">Contact</a></li>
									<li class="d-md-none ps-3 pe-3 mt-20">
										<a href="login.php" class="btn-one w-100">Join Waitlist</a>
									</li>
								</ul>
							</div>
						</nav>
					</div>
				</div>
			</div>
		</header>



		<!-- 
		=============================================
			Block Feature Thirty
		============================================== 
		-->
		<div class="block-feature-thirty bg-one border-30 z-1 pt-100 lg-pt-80 pb-130 lg-pb-80 mt-30 lg-mt-20 position-relative">
			<div class="container">
                <div class="row">
                    <div class="col-xxl-9 col-xl-8 col-lg-7 m-auto">
                        <div class="title-one text-center mb-80 lg-mb-40">
                            <h2>How SolSight Works</h2>
                        </div>
                    </div>
                </div>
				<div class="row">
                    <div class="col-lg-7 order-lg-last">
                        <div class="ps-xl-5 ms-xxl-5">
                            <p class="fs-22 fw-500 text-dark mb-65 md-mb-40">SolSight connects visually impaired users with sighted volunteers for live, on-demand video assistance through a simple mobile app.</p>
                            <p class="fs-22 fw-500 text-dark">Think of it as a pair of friendly eyes, just a tap away. With a simple voice command, get instant help with everyday tasks.</p>

                            <div class="counter-wrapper mt-100 xl-mt-60 lg-mt-30">
								<div class="row">
									<div class="col-7">
										<div class="counter-block-one mt-20">
											<div class="main-count fw-500 color-dark"><span class="counter">285</span>M+</div>
											<span class="fs-22">People We Can Help</span>
										</div>
									</div>
									<div class="col-5">
										<div class="counter-block-one mt-20">
											<div class="main-count fw-500 color-dark"><span class="counter">100</span>%</div>
											<span class="fs-22">Free for Users</span>
										</div>
									</div>
								</div>
							</div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <img src="assets/images/media/img_35.jpg" alt="SolSight App Interface" class="border-30 md-mt-40">
                    </div>
                </div>
			</div>
            <img src="assets/images/shape/shape_85.svg" alt="" class="shapes shape_02">
		</div>


		<!--
		=====================================================
			BLock Feature Two
		=====================================================
		-->
		<div class="block-feature-two mb-30 lg-mb-20">
			<div class="row gx-xl-4">
				<div class="col-lg-4 d-flex wow fadeInUp mt-30 lg-mt-20">
					<div class="card-style-one text-center border-30 bg-four w-100">
						<div class="icon rounded-circle d-flex align-items-center justify-content-center m-auto"><img src="assets/images/icon/icon_80.svg" alt=""></div>
						<h3>Instant Connection</h3>
						<p class="fs-24 fw-500 text-dark">Get connected with a volunteer in seconds through live video call.</p>
					</div>
				</div>
				<div class="col-lg-4 d-flex wow fadeInUp mt-30 lg-mt-20" data-wow-delay="0.1s">
					<div class="card-style-one text-center border-30 bg-four w-100">
						<div class="icon rounded-circle d-flex align-items-center justify-content-center m-auto"><img src="assets/images/icon/icon_81.svg" alt=""></div>
						<h3>Voice Activated</h3>
						<p class="fs-24 fw-500 text-dark">Simple voice commands to start assistance - no complex navigation needed.</p>
					</div>
				</div>
				<div class="col-lg-4 d-flex wow fadeInUp mt-30 lg-mt-20" data-wow-delay="0.2s">
					<div class="card-style-one text-center border-30 bg-four w-100">
						<div class="icon rounded-circle d-flex align-items-center justify-content-center m-auto"><img src="assets/images/icon/icon_82.svg" alt=""></div>
						<h3>Real-time Guidance</h3>
						<p class="fs-24 fw-500 text-dark">Volunteers see through your camera and provide verbal guidance.</p>
					</div>
				</div>
                <div class="col-lg-4 d-flex wow fadeInUp mt-30 lg-mt-20">
					<div class="card-style-one text-center border-30 bg-four w-100">
						<div class="icon rounded-circle d-flex align-items-center justify-content-center m-auto"><img src="assets/images/icon/icon_83.svg" alt=""></div>
						<h3>24/7 Availability</h3>
						<p class="fs-24 fw-500 text-dark">Round-the-clock assistance from our global volunteer community.</p>
					</div>
				</div>
				<div class="col-lg-4 d-flex wow fadeInUp mt-30 lg-mt-20" data-wow-delay="0.1s">
					<div class="card-style-one text-center border-30 bg-four w-100">
						<div class="icon rounded-circle d-flex align-items-center justify-content-center m-auto"><img src="assets/images/icon/icon_84.svg" alt=""></div>
						<h3>Secure & Private</h3>
						<p class="fs-24 fw-500 text-dark">End-to-end encryption and strict privacy controls for all users.</p>
					</div>
				</div>
				<div class="col-lg-4 d-flex wow fadeInUp mt-30 lg-mt-20" data-wow-delay="0.2s">
					<div class="card-style-one text-center border-30 bg-four w-100">
						<div class="icon rounded-circle d-flex align-items-center justify-content-center m-auto"><img src="assets/images/icon/icon_85.svg" alt=""></div>
						<h3>Token Rewards</h3>
						<p class="fs-24 fw-500 text-dark">Volunteers earn Solana-based tokens for their time and help.</p>
					</div>
				</div>
			</div>
		</div>



        <!--
		=====================================================
			BLock Feature One
		=====================================================
		-->
		<div class="block-feature-one border-30 bg-one mb-30 lg-mb-20 pt-150 lg-pt-80 pb-200">
			<div class="container">
				<div class="row align-items-center">
					<div class="col-xxl-7 col-lg-6">
						<div class="pe-lg-5 me-xxl-4 md-mb-60">
							<div class="title-one">
								<h2>Why Choose SolSight?</h2>
							</div>
							<div class="accordion accordion-style-five me-xxl-5 mt-35 lg-mt-30" id="accordionThree">
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                            Completely Free for Users
                                        </button>
                                      </h2>
                                      <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionThree">
                                        <div class="accordion-body">
                                            <p class="fs-22">We believe accessibility should be free. Visually impaired users never pay for assistance.</p>
                                        </div>
                                      </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                            Blockchain Powered Rewards
                                        </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionThree">
                                        <div class="accordion-body">
                                            <p class="fs-22">Volunteers earn instant, transparent rewards on Solana blockchain for their contributions.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="true" aria-controls="collapseThree">
                                            Global Community
                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionThree">
                                        <div class="accordion-body">
                                            <p class="fs-22">Connect with compassionate helpers worldwide, breaking down geographical barriers.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
						</div>
					</div>
					<div class="col-xxl-5 col-lg-6 col-md-7 m-auto text-end">
						<div class="img-holder z-1 d-inline-block position-relative">
							<img src="assets/images/assets/card_01.png" alt="SolSight App">
						</div>
					</div>
				</div>
			</div>
		</div>



		<!--
		=====================================================
			Feedback Section One
		=====================================================
		-->
		<div class="feedback-section-one mb-30 lg-mb-20">
			<div class="feedback-slider-one">
				<div class="item">
					<div class="feedback-block-one bg-three border-30">
						<div class="d-flex align-items-center justify-content-between">
							<img src="assets/images/logo/p_logo_07.png" alt="Testimonial">
							<div class="icon rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_04.svg" alt=""></div>
						</div>
						<blockquote>
							"SolSight has transformed how I shop for groceries. I can now read labels and find what I need independently."
						</blockquote>
						<div class="d-sm-flex align-items-center justify-content-between">
							<p class="m0"><span class="fw-500 text-dark fs-20">David Martinez,</span> Regular User</p>
							<ul class="style-none d-flex rating">
								<li><i class="bi bi-star-fill"></i></li>
								<li><i class="bi bi-star-fill"></i></li>
								<li><i class="bi bi-star-fill"></i></li>
								<li><i class="bi bi-star-fill"></i></li>
								<li><i class="bi bi-star-fill"></i></li>
							</ul>
						</div>
					</div>
				</div>

				<div class="item">
					<div class="feedback-block-one bg-three border-30">
						<div class="d-flex align-items-center justify-content-between">
							<img src="assets/images/logo/p_logo_08.png" alt="Testimonial">
							<div class="icon rounded-circle d-flex align-items-center justify-content-center"><img src="assets/images/icon/icon_04.svg" alt=""></div>
						</div>
						<blockquote>
							"As a volunteer, I've helped people read medicine labels, navigate streets, and even choose matching outfits!"
						</blockquote>
						<div class="d-sm-flex align-items-center justify-content-between">
							<p class="m0"><span class="fw-500 text-dark fs-20">Emily Chen, </span> Volunteer</p>
							<ul class="style-none d-flex rating">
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




		<!--
		=====================================================
			Fancy Banner One
		=====================================================
		-->
		<div class="fancy-banner-one position-relative z-1 bg-one border-30 text-center pt-130 lg-pt-80 pb-130 lg-pb-80 mb-30 lg-mb-20">
			<div class="container">
				<div class="row">
					<div class="col-xxl-8 col-lg-7 m-auto">
						<div class="title-one mb-35 lg-mb-30">
							<h2>Ready to Experience SolSight?</h2>
						</div>
					</div>
				</div>
				<p class="fs-28 mb-45 lg-mb-30">Join our waitlist and be among the first to access our platform.</p>
				<a href="login.php" class="btn-two xl">Join Waitlist</a>
			</div>
			<img src="assets/images//assets/ils_02.png" alt="" class="shapes shape_01">
			<img src="assets/images//assets/ils_03.png" alt="" class="shapes shape_02">
		</div>



		<!--
		=====================================================
			Footer One
		=====================================================
		-->
		<div class="footer-one border-30 bg-one">
			<div class="position-relative z-1">
				<div class="container">
					<div class="email-banner position-relative z-1 bg-three border-30">
						<div class="row align-items-center">
							<div class="col-lg-6">
								<h3>Subscribe to Updates!</h3>
							</div>
							<div class="col-lg-6">
								<form action="#" class="position-relative">
									<input type="email" placeholder="Your email address">
									<button class="tran3s"><img src="assets/images/icon/icon_05.svg" alt="" class="m-auto"></button>
								</form>
							</div>
						</div>
					</div>
					<div class="position-relative">
						<div class="row">
							<div class="col-lg-3">
								<div class="footer-intro mb-30">
									<div class="logo">
										<a href="index.php">
											<img src="assets/images/logo/logo_01.svg" alt="SolSight">
										</a>
									</div>
								</div>
							</div>
							<div class="col-lg-2 col-md-3 col-6">
								<div class="footer-nav mb-20">
									<ul class="footer-nav-link style-none">
										<li><a href="about-us-v1.php">About</a></li>
										<li><a href="project-details.php">Our Project</a></li>
										<li><a href="service-v1.php">Service</a></li>
										<li><a href="blog-v3.php">News</a></li>
										<li><a href="contact-v1.php">Contact</a></li>
									</ul>
								</div>
							</div>
							<div class="col-lg-2 col-md-3 col-6">
								<div class="footer-nav mb-20">
									<ul class="footer-nav-link style-none">
										<li><a href="team-v1.php">Team</a></li>
										<li><a href="login.php">Join Waitlist</a></li>
										<li><a href="contact-v1.php">Partner With Us</a></li>
									</ul>
								</div>
							</div>
							<div class="col-lg-3 col-md-3 col-sm-6">
								<div class="footer-contact mb-20">
									<p class="fw-500 fs-20 text-dark mb-30 md-mb-20">[Your Address Here]</p>
									<a href="#" class="tel fw-500 fs-24 tran3s mb-40">[Your Phone Number]</a>
									<ul class="style-none d-flex align-items-center social-icon">
										<li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
										<li><a href="#"><i class="fa-brands fa-linkedin"></i></a></li>
										<li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
									</ul>
								</div>
							</div>
						</div>
						<p class="copyright-text m0"><strong class="text-dark">@2024 SolSight.</strong> All Right Reserved. </p>
					</div>
				</div>
			</div>
		</div>

		<button class="scroll-top">
			<i class="bi bi-arrow-up-short"></i>
		</button>

		<?php include 'partials/vendor-scripts.php'; ?>
	</div>
</body>
</html>