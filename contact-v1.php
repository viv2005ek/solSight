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
			Inner Banner Two
		============================================== 
		-->
		<div class="inner-banner-two bg-one border-30 z-1 pt-100 lg-pt-60 pb-90 lg-pb-50 mt-30 lg-mt-20 position-relative">
			<div class="container">
                <div class="title-one text-center">
                    <h2>Contact Us</h2>
                </div>
			</div>
            <img src="assets/images/shape/shape_89.svg" alt="" class="shapes shape_01">
		</div>


		<!--
		=====================================================
			Contact Section Two
		=====================================================
		-->
		<div class="contact-section-two bg-one position-relative z-1 pt-110 lg-pt-80 pb-120 lg-pb-80 border-30 mb-30 lg-mb-20 mt-30 lg-mt-20">
			<div class="contact-banner-one">
                <div class="container">
                    <div class="row align-items-center">
						<div class="col-xl-3 col-lg-4">
							<div class="block d-flex align-items-center">
								<div class="icon d-flex align-items-center justify-content-center rounded-circle"><img src="assets/images/icon/icon_43.svg" alt=""></div>
								<div class="text">
									<div class="title">General Inquiries</div>
									<span class="fs-20">[Your Email Address]</span>
								</div>
							</div>
						</div>
						<div class="col-xl-6 col-lg-4">
							<div class="block d-flex align-items-center justify-content-lg-center position-relative z-1 skew-line pt-5 pb-5 md-mt-20 md-mb-20">
								<div class="d-flex align-items-center">
									<div class="icon d-flex align-items-center justify-content-center rounded-circle"><img src="assets/images/icon/icon_44.svg" alt=""></div>
									<div class="text">
										<div class="title">Partnership Inquiries</div>
										<span class="fs-20">partners@solsight.org</span>
									</div>
								</div>
							</div>
						</div>
						<div class="col-xl-3 col-lg-4">
							<div class="block d-flex align-items-center ps-xl-5">
								<div class="icon d-flex align-items-center justify-content-center rounded-circle"><img src="assets/images/icon/icon_45.svg" alt=""></div>
								<div class="text">
									<div class="title">Join Waitlist</div>
									<span class="fs-20">waitlist@solsight.org</span>
								</div>
							</div>
						</div>
					</div>
                </div>
            </div>

            <div class="container">
                <div class="form-style-one mt-120 lg-mt-80">
                    <h3 class="font-Montserrat text-center pb-20">Interested in partnering or learning more?</h3>
                    <form action="inc/contact.php" id="contact-form" data-toggle="validator">
                        <div class="messages"></div>
                        <div class="row controls">
                            <div class="col-sm-6">
                                <div class="input-group-meta form-group mb-30">
                                    <label for="">Name*</label>
                                    <input type="text" placeholder="Full Name*" name="name" required="required" data-error="Name is required.">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group-meta form-group mb-30">
                                    <label for="">Email*</label>
                                    <input type="email" placeholder="Email Address*" name="email" required="required" data-error="Valid email is required.">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input-group-meta form-group mb-35">
                                    <label for="">Organization (optional)</label>
                                    <input type="text" placeholder="Your organization..." name="organization">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input-group-meta form-group mb-35">
                                    <label for="">Interest</label>
                                    <select name="interest" class="form-select">
                                        <option value="">Select your interest</option>
                                        <option value="partnership">Partnership</option>
                                        <option value="investment">Investment</option>
                                        <option value="volunteer">Volunteer</option>
                                        <option value="user">Potential User</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input-group-meta form-group mb-35">
                                    <textarea placeholder="Tell us about your interest in SolSight..." name="message" required="required" data-error="Please, leave us a message."></textarea>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-12 mt-20"><button class="btn-five tran3s m-auto">Send Message</button></div>
                        </div>
                    </form>
                </div>
            </div>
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
									<p class="fw-500 fs-20 text-dark mb-30 md-mb-20">[Your Company Address]</p>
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
</body>
</html>