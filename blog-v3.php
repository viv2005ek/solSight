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
						<div class="right-widget ms-auto ms-lg-0 order-lg-3">
							<ul class="d-flex align-items-center style-none">
								<li class="d-none d-sm-inline-block">
									<a href="contact-v1.php" class="btn-five tran3s">Partner With Us</a>
                                </li>
								<li class="ms-4"><button class="sidenavbtn rounded-circle tran3s" type="button" data-bs-toggle="offcanvas" data-bs-target="#sideNav" aria-controls="sideNav"><i class="fa-sharp fa-light fa-bars-filter"></i></button></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</header> 



		<!-- 
		=============================================
			Blog Section One
		============================================== 
		-->
		<div class="blog-section-one mt-200 xl-mt-150 mb-120 lg-mb-80">
			<div class="container">
				<div class="title-three text-center mb-80 lg-mb-40">
                    <h2>SolSight News & Updates</h2>
                </div>

                <div class="filter-nav-one">
                    <ul class="style-none d-flex justify-content-center flex-wrap isotop-menu-wrapper">
                        <li class="is-checked" data-filter="*">All</li>
                        <li data-filter=".product">Product Updates</li>
                        <li data-filter=".community">Community</li>
                        <li data-filter=".tech">Technology</li>
                        <li data-filter=".impact">Impact Stories</li>
                    </ul>
                </div>


                <div id="isotop-gallery-wrapper" class="grid-2column pt-60 lg-pt-40">
                    <div class="grid-sizer"></div>
                    <div class="isotop-item product tech">
                        <article class="blog-meta-one style-two mb-70 lg-mb-40">
                            <div class="media">
                                <img src="assets/images/blog/blog_img_10.jpg" alt="SolSight App Launch">
                            </div>
                            <div class="post-meta position-relative z-1">
                                <div class="date">23 Apr, 2024</div>
                                <a href="blog-details.php" class="blog-title d-block"><h4>SolSight Beta Launch: First Look at Our Accessibility Platform</h4></a>
                                <div class="d-lg-flex justify-content-between align-items-center">
                                    <ul class="style-none tags d-flex flex-wrap">
                                        <li><a href="blog-details.php">Product</a></li>
                                        <li><a href="blog-details.php">Launch</a></li>
                                    </ul>
                                    <a href="blog-details.php" class="read-more rounded-circle tran3s md-mt-20"><i class="bi bi-arrow-up-right"></i></a>
                                </div>
                            </div>
                        </article>
                    </div>

                    <div class="isotop-item community impact">
                        <article class="blog-meta-one style-two mb-70 lg-mb-40">
                            <div class="media">
                                <img src="assets/images/blog/blog_img_11.jpg" alt="Volunteer Community">
                            </div>
                            <div class="post-meta position-relative z-1">
                                <div class="date">15 Apr, 2024</div>
                                <a href="blog-details.php" class="blog-title d-block"><h4>Building a Global Community of Compassionate Helpers</h4></a>
                                <div class="d-lg-flex justify-content-between align-items-center">
                                    <ul class="style-none tags d-flex flex-wrap">
                                        <li><a href="blog-details.php">Community</a></li>
                                        <li><a href="blog-details.php">Volunteers</a></li>
                                    </ul>
                                    <a href="blog-details.php" class="read-more rounded-circle tran3s md-mt-20"><i class="bi bi-arrow-up-right"></i></a>
                                </div>
                            </div>
                        </article>
                    </div>

                    <div class="isotop-item tech product">
                        <article class="blog-meta-one style-two mb-70 lg-mb-40">
                            <div class="media">
                                <img src="assets/images/blog/blog_img_12.jpg" alt="Blockchain Technology">
                            </div>
                            <div class="post-meta position-relative z-1">
                                <div class="date">08 Apr, 2024</div>
                                <a href="blog-details.php" class="blog-title d-block"><h4>Why We Chose Solana Blockchain for Volunteer Rewards</h4></a>
                                <div class="d-lg-flex justify-content-between align-items-center">
                                    <ul class="style-none tags d-flex flex-wrap">
                                        <li><a href="blog-details.php">Blockchain</a></li>
                                        <li><a href="blog-details.php">Technology</a></li>
                                    </ul>
                                    <a href="blog-details.php" class="read-more rounded-circle tran3s md-mt-20"><i class="bi bi-arrow-up-right"></i></a>
                                </div>
                            </div>
                        </article>
                    </div>

                    <div class="isotop-item impact community">
                        <article class="blog-meta-one style-two mb-70 lg-mb-40">
                            <div class="media">
                                <img src="assets/images/blog/blog_img_13.jpg" alt="User Story">
                            </div>
                            <div class="post-meta position-relative z-1">
                                <div class="date">01 Apr, 2024</div>
                                <a href="blog-details.php" class="blog-title d-block"><h4>How SolSight Helped Maria Regain Her Independence</h4></a>
                                <div class="d-lg-flex justify-content-between align-items-center">
                                    <ul class="style-none tags d-flex flex-wrap">
                                        <li><a href="blog-details.php">Impact</a></li>
                                        <li><a href="blog-details.php">Stories</a></li>
                                    </ul>
                                    <a href="blog-details.php" class="read-more rounded-circle tran3s md-mt-20"><i class="bi bi-arrow-up-right"></i></a>
                                </div>
                            </div>
                        </article>
                    </div>

                    <div class="isotop-item product tech">
                        <article class="blog-meta-one style-two mb-70 lg-mb-40">
                            <div class="media">
                                <img src="assets/images/blog/blog_img_14.jpg" alt="App Features">
                            </div>
                            <div class="post-meta position-relative z-1">
                                <div class="date">25 Mar, 2024</div>
                                <a href="blog-details.php" class="blog-title d-block"><h4>Voice Command Features: Making Technology Accessible to All</h4></a>
                                <div class="d-lg-flex justify-content-between align-items-center">
                                    <ul class="style-none tags d-flex flex-wrap">
                                        <li><a href="blog-details.php">Features</a></li>
                                        <li><a href="blog-details.php">Accessibility</a></li>
                                    </ul>
                                    <a href="blog-details.php" class="read-more rounded-circle tran3s md-mt-20"><i class="bi bi-arrow-up-right"></i></a>
                                </div>
                            </div>
                        </article>
                    </div>

                    <div class="isotop-item community impact">
                        <article class="blog-meta-one style-two mb-70 lg-mb-40">
                            <div class="media">
                                <img src="assets/images/blog/blog_img_15.jpg" alt="Partnership">
                            </div>
                            <div class="post-meta position-relative z-1">
                                <div class="date">18 Mar, 2024</div>
                                <a href="blog-details.php" class="blog-title d-block"><h4>Partnering with Vision NGOs for Greater Impact</h4></a>
                                <div class="d-lg-flex justify-content-between align-items-center">
                                    <ul class="style-none tags d-flex flex-wrap">
                                        <li><a href="blog-details.php">Partnerships</a></li>
                                        <li><a href="blog-details.php">Community</a></li>
                                    </ul>
                                    <a href="blog-details.php" class="read-more rounded-circle tran3s md-mt-20"><i class="bi bi-arrow-up-right"></i></a>
                                </div>
                            </div>
                        </article>
                    </div>
                </div>

                <ul class="pagination-one d-flex justify-content-center align-items-center style-none pt-40">
                    <li class="active"><a href="#">1</a></li>
                    <li><a href="#">2</a></li>
                    <li><a href="#">3</a></li>
                    <li class="ms-2"><a href="#" class="d-flex align-items-center">Next <img src="assets/images/icon/icon_15.svg" alt="" class="ms-2"></a></li>
                </ul>
			</div>
		</div>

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
                                    <h3 class="text-white">Subscribe to our <span>newsletter.</span></h3>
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
										<li><a href="contact-v1.php">Partner</a></li>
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
		</div>

		<button class="scroll-top">
			<i class="bi bi-arrow-up-short"></i>
		</button>

        <?php include 'partials/vendor-scripts.php'; ?>
        <script  src="assets/vendor/isotope.pkgd.min.js"></script>
</body>
</html>