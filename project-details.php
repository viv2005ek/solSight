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
									<a href="contact-v1.php" class="btn-five tran3s">Partner With Us</a>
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
			Project Details
		=====================================================
		-->
		<div class="project-details mt-200 xl-mt-150">
			<div class="container">
				<div class="position-relative">
					<div class="row align-items-end">
                        <div class="col-md-8">
                            <div class="title-three">
                                <h2>SolSight: Accessibility Platform</h2>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex justify-content-md-end">
                                <ul class="style-none d-flex align-items-center share-icon mb-15 sm-mt-30">
                                    <li>Share</li>
                                    <li><a href="https://www.facebook.com/"><i class="fa-brands fa-facebook"></i></a></li>
									<li><a href="https://x.com/"><i class="fa-brands fa-twitter"></i></a></li>
									<li><a href="https://www.instagram.com/"><i class="fa-brands fa-instagram"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="border-top border-2 border-dark mt-55 lg-mt-30 sm-mt-10 pt-60 lg-pt-20 pb-80 lg-pb-40">
                        <ul class="project-info style-none d-flex flex-wrap justify-content-between">
                            <li>
                                <h6>Date</h6>
                                <span>Coming Soon 2024</span>
                            </li>
                            <li>
                                <h6>Organization</h6>
                                <span>SolSight Inc.</span>
                            </li>
                            <li>
                                <h6>Category</h6>
                                <span>Accessibility Tech & Mobile App</span>
                            </li>
                            <li>
                                <h6>Website</h6>
                                <span>solsight.org</span>
                            </li>
                        </ul>
                    </div>

					<div class="media-lg">
                        <img src="assets/images/media/img_70.jpg" alt="SolSight App Interface" class="w-100">
                    </div>

                    <h3>Project Overview.</h3>
                    <p>SolSight is a revolutionary free mobile app that connects blind and visually impaired individuals with sighted volunteers for live, on-demand video assistance. We're building a platform that combines human empathy with modern technology to create a more connected and supportive world for the 285+ million people worldwide living with visual impairments.</p>
                    <p>Our mission is to empower independence and break down barriers by providing instant access to visual assistance through a simple, voice-activated interface. By leveraging blockchain technology for volunteer rewards, we're creating a sustainable ecosystem where everyone benefits.</p>
                    
                    <h3>The Problem We Solve</h3>
                    <p>For millions of people who are blind or visually impaired, daily life presents constant challenges that others don't see. Simple tasks like reading mail, identifying products at the grocery store, navigating unfamiliar environments, or matching clothing become significant obstacles.</p>
                    <ul class="style-none list-type-one mb-35">
                        <li><span>Limited Independence -</span> Screen readers can't describe unlabeled objects or navigate busy streets, creating dependency on family and friends</li>
                        <li><span>Everyday Challenges -</span> Simple questions like "Is this the right can?" or "What does this medicine label say?" become major hurdles</li>
                        <li><span>Social Isolation -</span> Lack of accessible technology leads to reduced social participation and community engagement</li>
                    </ul>
                    <p>Current solutions are either too expensive, not readily available, or don't provide the real-time visual assistance needed for spontaneous situations. SolSight bridges this gap with instant, free access to human helpers.</p>

                    <div class="row">
                        <div class="col-md-8">
                            <div class="media-md mb-25"><img src="assets/images/media/img_71.jpg" alt="User receiving assistance" class="w-100"></div>
                        </div>
                        <div class="col-md-4">
                            <div class="media-md mb-25"><img src="assets/images/media/img_72.jpg" alt="Volunteer interface" class="w-100"></div>
                            <div class="media-md mb-25"><img src="assets/images/media/img_73.jpg" alt="Mobile app screens" class="w-100"></div>
                        </div>
                    </div>
                    
                    <h3>Our Innovative Solution</h3>
                    <p>We created a two-sided platform that helps everyone while building a sustainable model for social impact:</p>
                    
                    <h4>For Visually Impaired Users:</h4>
                    <ul class="style-none list-type-one mb-35">
                        <li><span>Instant Help -</span> Open the app and request assistance with just your voice - no complex navigation needed</li>
                        <li><span>Live Video Assistance -</span> Connect instantly with available volunteers who see through your camera and provide verbal guidance</li>
                        <li><span>Complete Privacy -</span> End-to-end encryption and strict data protection protocols</li>
                        <li><span>Always Free -</span> No charges for users - accessibility should be free for everyone</li>
                    </ul>

                    <h4>For Volunteers:</h4>
                    <ul class="style-none list-type-one mb-35">
                        <li><span>Make Real Impact -</span> Provide immediate help that directly improves someone's quality of life</li>
                        <li><span>Earn Rewards -</span> Receive Solana-based tokens for your time and assistance</li>
                        <li><span>Flexible Participation -</span> Help when you have time, from anywhere in the world</li>
                        <li><span>Build Community -</span> Join a global network of compassionate helpers making a difference</li>
                    </ul>

                    <h3>Technology & Innovation</h3>
                    <p>Why we chose blockchain and what makes our approach unique:</p>
                    <ul class="style-none list-type-one mb-35">
                        <li><span>Solana Blockchain -</span> Fast, low-cost transactions perfect for micro-rewards and global scalability</li>
                        <li><span>Voice-First Design -</span> Built specifically for accessibility with comprehensive voice command support</li>
                        <li><span>Real-time Video -</span> Optimized for low bandwidth while maintaining quality and reliability</li>
                        <li><span>Smart Contracts -</span> Transparent, automated reward distribution that ensures fairness</li>
                    </ul>

                    <h3>Process & Development</h3>
                    <p>Our journey from concept to launch involved extensive research and collaboration:</p>
                    <ul class="style-none list-type-one mb-35">
                        <li><span>User Research -</span> Conducted hundreds of interviews with visually impaired individuals to understand real needs</li>
                        <li><span>Accessibility Testing -</span> Worked with accessibility experts and beta testers to refine the user experience</li>
                        <li><span>Blockchain Integration -</span> Developed custom smart contracts for secure, instant reward distribution</li>
                        <li><span>Security First -</span> Implemented enterprise-grade security and privacy protections from day one</li>
                    </ul>

                    <h3>Our Impact & Vision</h3>
                    <p>We measure success not just in downloads, but in lives transformed:</p>
                    
                    <div class="row mb-40">
                        <div class="col-md-4">
                            <div class="impact-stat text-center">
                                <div class="stat-number">285M+</div>
                                <div class="stat-label">People We Can Help Worldwide</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="impact-stat text-center">
                                <div class="stat-number">100%</div>
                                <div class="stat-label">Free for Users Always</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="impact-stat text-center">
                                <div class="stat-number">24/7</div>
                                <div class="stat-label">Global Availability</div>
                            </div>
                        </div>
                    </div>

                    <p>Our vision extends beyond the current platform. We're building toward a future where:</p>
                    <ul class="style-none list-type-one mb-35">
                        <li>AI assistance complements human volunteers for even faster response times</li>
                        <li>Multiple languages and cultures are supported through our global volunteer network</li>
                        <li>Partnerships with NGOs and institutions expand our reach to underserved communities</li>
                        <li>New features like object recognition and navigation assistance enhance independence</li>
                    </ul>

                    <h3>Join Our Mission</h3>
                    <p>We believe in a world where everyone can navigate their life with confidence, regardless of visual ability. Technology should bridge gaps, not create them. With SolSight, we're turning that belief into reality.</p>
                    <p>Whether you're interested in using our platform, volunteering your time, partnering with us, or supporting our mission in other ways - we'd love to have you join our community.</p>

                    <div class="page-pagination mt-90 lg-mt-50 border-top border-bottom border-2 border-dark">
                        <ul class="style-none d-flex justify-content-between">
                            <li>
                                <a href="service-v1.php">
                                    <span class="d-flex align-items-center align-items-md-end">
                                        <i class="bi bi-arrow-left"></i>
                                        <span class="ms-3 ms-md-4">
                                            <span class="pr-dir text-uppercase d-block">Previous</span>
                                            <span class="pr-name d-none d-md-block tran3s fw-500">How SolSight Works</span>
                                        </span>
                                    </span>
                                </a>
                            </li>
                            <li>
                                <a href="contact-v1.php">
                                    <span class="d-flex align-items-center text-end align-items-md-end">
                                        <span class="me-3 me-md-4">
                                            <span class="pr-dir text-uppercase d-block">Next</span>
                                            <span class="pr-name d-none d-md-block tran3s fw-500">Partner With Us</span>
                                        </span>
                                        <i class="bi bi-arrow-right"></i>
                                    </span>
                                </a>
                            </li>
                        </ul>
                    </div>
				</div>
			</div>
		</div>
        <!-- /.project-details -->




		<!--
		=====================================================
			Fancy Banner Eight
		=====================================================
		-->
		<div class="fancy-banner-eight position-relative z-1 mt-200 xl-mt-150 lg-mt-100 mb-120 lg-mb-80">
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
						<a href="contact-v2.php" class="btn-seventeen mt-50 lg-mt-30">Join Our Mission</a>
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