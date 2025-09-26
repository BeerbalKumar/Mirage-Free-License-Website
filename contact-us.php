<?php
session_start();
include './admin/common/db.php';

if (isset($_POST['submit'])) {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $experience = $_POST['experience'];
    $message = $_POST['message'];
    $reward = $_POST['reward'];
    $testing_team = isset($_POST['testingTeam']) ? 1 : 0;
    $updates = isset($_POST['updates']) ? 1 : 0;

    $sql = "INSERT INTO feedback (first_name, last_name, email, experience, message, reward, testing_team, updates)
            VALUES ('$first_name', '$last_name', '$email', '$experience', '$message', '$reward', '$testing_team', '$updates')";

    if ($conn->query($sql) === true) {
        $_SESSION['show_modal'] = true; // Trigger modal
    } else {
        $_SESSION['show_modal'] = false; // In case of failure
    }

    header("Location: " . $_SERVER['PHP_SELF']); // Redirect to prevent form resubmission
    exit;
}
?>




<html lang="en" data-bs-theme="dark">

	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta name="description" content="Eventiva description contents">
		<title>Mirage - The Music's Playground </title>
		<link rel="shortcut icon" type="images/png" href="assets/images/global/favicon.ico">

		<!-- Google fonts -->	
		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		<link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,600;1,700;1,800&family=Plus+Jakarta+Sans:wght@400;600&family=Poppins:wght@400;600;700;800;900&family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet"> 

		
		
		<link rel="stylesheet" href="assets/css/animate.css">
		<link rel="stylesheet" href="assets/css/magnific-popup.css">
		<link rel="stylesheet" href="assets/css/swiper-bundle.min.css">
		<link rel="stylesheet" href="assets/css/odometer.css">
		<link rel="stylesheet" href="assets/css/leaflet.css">
		<link rel="stylesheet" href="assets/css/leaflet-routing-machine.css">
		

		
		
		<!-- Main CSS -->
		<link rel="stylesheet" href="assets/css/style.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

		
	</head>



	<body class="home-1">
		<div class="ball"></div>
		<div class="cursor-text"></div>

		<div class="preloader">
			<dotlottie-player 
				src="https://lottie.host/3d92021a-6dd9-486a-af48-33aa743f6b14/IeQR3BIjpf.json" 
				background="#04000A" 
				speed="1" 
				style="width: 100%; height: 100%" 
				direction="1" 
				mode="normal" 
				loop 
				autoplay>
			</dotlottie-player>
			<script src="https://unpkg.com/@dotlottie/player-component@latest/dist/dotlottie-player.mjs" type="module"></script>
		</div>
		
		
		<!-- Header ======================-->	
		<header class="header-section header-2 ordered-list-header sticky-navbar hover-menu">
			<div class="container">
				<nav class="navbar navbar-expand-xl">
					<div class="d-flex w-100 justify-content-between align-items-center">
						<a class="navbar-brand" href="index.html" aria-label="nav-brands">
							<img src="assets/images/global/logo.png" class="logo-light" alt="logo">
							<img src="assets/images/global/logo-dark.png" class="logo-dark" alt="logo">
						</a>

						<button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#navContentmenu" aria-controls="navContentmenu" aria-expanded="false" aria-label="Toggle navigation">
							<span class="navbar-toggler-icon"></span>		
						</button>

						<div class="d-none d-xl-block">
							<div class="d-flex gap-40 align-items-center">
								<a href="contact-us.php" class="btn btn-gradient d-inline-flex align-items-center gap-2" aria-label="buttons">
									<img src="assets/images/icons/Screenshot_103.png">
								Beta Testers</a>
							</div>							
						</div>
					</div>
				</nav>
			</div>			
		</header>
		<!-- Header ======================-->


		<div class="offcanvas offcanvas-top" id="navContentmenu" data-bs-backdrop="static" tabindex="-1">
			<div class="offcanvas-header">
			<a class="navbar-brand" href="index.html" aria-label="nav-brands"><img src="assets/images/global/logo.png" alt="logo"></a>
				<button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
			</div>
			<div class="offcanvas-body d-flex justify-content-center">				
				<ul class="navbar-nav custom-navbar-nav mb-2 mb-lg-0">										
					<li class="nav-item">
						<a class="nav-link text-uppercase" href="contact-us.html" aria-label="nav-links">							
							<span class="fw-semibold">Beta Testers</span>
						</a>
					</li>			  
				</ul>				
			</div>
		</div>


		<div class="main"  data-bs-spy="scroll" data-bs-target="#navContentmenu" data-bs-root-margin="0px 0px -50%" data-bs-smooth-scroll="true">


		<div class="main"  data-bs-spy="scroll" data-bs-target="#navContentmenu" data-bs-root-margin="0px 0px -50%" data-bs-smooth-scroll="true">

			<!--Banner Section ======================-->
			<section class="banner-section banner-1 banner-2 position-relative parallax">		
				<div class="container">
					<div class="banner-wrapper d-flex gap-20 gap-lg-40 justify-content-center align-items-lg-center flex-column">
						<h2 class="banner-heading display-3 fw-extra-bold custom-jakarta mb-0">Your Feedback Matters</h2>
						<nav aria-label="breadcrumb">
							<ol class="blog-breadcrumb breadcrumb">
							  <li class="breadcrumb-item"><a href="index.html">Home</a></li>
							  <li class="breadcrumb-item active" aria-current="page">Beta Testers</li>
							</ol>
						</nav>
					</div>
				</div>								
			</section>
			<!--Banner Section ======================-->
			
			<section id="sponsors" class="sponsor-section sponsor-2 position-relative pt-40 pt-lg-90 pt-xxl-100">

    			<div class="container">			
        			<div class="row gy-4 gy-lg-0 align-items-lg-end justify-content-lg-between mb-10 mb-lg-10">
            			<div class="col-lg-5 order-lg-1">
                			<div class="highlights-text">
                    			<p class="custom-jakarta custom-font-style-2 text-lg-start mb-2">
                        			Mirage values the contribution of artists and music industry stakeholders by equitably sharing the revenue generated from their content. We prioritize transparency and collaboration to support the musical ecosystem.
                    			</p>
                			</div>
            			</div>
            			<div class="col-lg-4 order-lg-2">
                			<div class="section-title text-lg-end">
                    			<span class="fs-3 straight-line-wrapper fw-semibold position-relative custom-roboto"><span class="straight-line"></span>Empowering</span>
                    			<h2 class="title display-3 fw-extra-bold mb-n2 text-opacity custom-roboto">Artists</h2>
                    			<h3 class="sub-title display-3 fw-extra-bold primary-text-shadow custom-roboto">Together</h3>						
                			</div>    
           	 			</div>
        			</div>				
    			</div>
			</section>

			<!--Contact Section ======================-->
			<section class="contact-section contact-page pt-30 pt-lg-60 pt-xxl-80">
				<div class="container">
					<div class="row gy-20 gy-lg-0 align-items-lg-end justify-content-lg-between mb-30 mb-lg-70">
						<div class="col-lg-5">
							<div class="section-title section-title-style-2">
								<span class="fs-3 straight-line-wrapper fw-semibold position-relative"> <span class="straight-line"></span>Show Interest</span>
								<h2 class="title display-3 fw-extra-bold mb-n2 text-opacity">Get</h2>
								<h3 class="sub-title display-3 fw-extra-bold primary-text-shadow">In Touch</h3>
							</div>
							
							<p class="text-light set-font-14 mandatory-text" style="font-style: italic; margin-bottom: 5px;">
							    Fill out the form and get an exclusive legendary card reward!
							</p>
							<!-- section-title -->
							<p class="text-light set-font-14 mandatory-text" style="font-style: italic; margin-bottom: 5px;">All fields marked with * are mandatory!</p>
						</div>
					</div>
					<!-- row -->
					<div class="contact-us-form" style="margin-top: 1px;">
						<form id="contactForm" action="" method="POST" enctype="multipart/form-data">
							<div class="row gx-5 gy-4 gy-lg-5">
								<div class="col-lg-4">
									<input type="text" class="form-control" id="firstName" name="first_name" placeholder="First Name *" required>
								</div>
					
								<div class="col-lg-4">
									<input type="text" class="form-control" id="lastName" name="last_name" placeholder="Last Name *" required>
								</div>
					
								<div class="col-lg-4">
									<input type="email" class="form-control" name="email" placeholder="Email *" required>
								</div>					

								<div class="col-12">
									<p class="text-light set-font-14 mb-2">How would you rate the experience? *</p>
									<div class="rating">
										<input type="radio" id="star5" name="experience" value="5" required>
										<label for="star5" class="star">&#9733;&#9733;&#9733;&#9733;&#9733;</label>
										
										<input type="radio" id="star4" name="experience" value="4">
										<label for="star4" class="star">&#9733;&#9733;&#9733;&#9733;</label>
										
										<input type="radio" id="star3" name="experience" value="3">
										<label for="star3" class="star">&#9733;&#9733;&#9733;</label>
										
										<input type="radio" id="star2" name="experience" value="2">
										<label for="star2" class="star">&#9733;&#9733;</label>
										
										<input type="radio" id="star1" name="experience" value="1">
										<label for="star1" class="star">&#9733;</label>
									</div>
								</div>
								

								<div class="col-12">
									<textarea class="form-control" name="message" placeholder="Got feedback? Any ideas to make Mirage even better?" id="form-textarea" style="height: 100px"></textarea>
								</div>

								<div class="col-lg-12">
									<p class="text-light set-font-14">Are you using the iOS version on iPhone or the Android version? *</p>
									<div class="row">
										<div class="col-md-6 d-flex align-items-center">
											<div class="d-flex align-items-center gap-3 set-bg-none-radio">
												<input type="radio" class="d-inline-block" style="height:22px;width:22px;" name="reward" value="ios">
												<label class="set-font-14">iOS version</label>
											</div>
											<img src="assets/images/iOS_logo.png" alt="iPhone" style="max-width: 100px; height: auto; margin-left: 10px;">
										</div>
								
										<div class="col-md-6 d-flex align-items-center">
											<div class="d-flex align-items-center gap-3 set-bg-none-radio">
												<input type="radio" class="d-inline-block" style="height:22px;width:22px;" name="reward" value="android">
												<label class="set-font-14">Android version</label>
											</div>
											<img src="assets/images/Android_logo.png" alt="Android Phone" style="max-width: 100px; height: auto; margin-left: 10px;">
										</div>
									</div>
								</div>
								
								
								
								<div class="col-12">
									<div class="form-check">
										<input class="form-check-input" type="checkbox" value="" id="testingTeam">
										<label class="form-check-label" for="testingTeam">
											I want to be part of the official pre-release testing team (2025)
										</label>
									</div>
								</div>
								
								<div class="col-12">
									<div class="form-check">
										<input class="form-check-input" type="checkbox" value="" id="updates">
										<label class="form-check-label" for="updates">
											Keep me in the loop about future updates
										</label>
									</div>
								</div>
								
								<div class="col-12">
									<p class="text-light set-font-14">Your personal data is securely stored and will be used solely for the purpose of delivering your reward and providing information regarding the two aforementioned topics</p>
								</div>
								
								<div class="col-12">
									
									<input type="submit" class="btn btn-gradient d-inline-flex" aria-label="buttons" name="submit" value="Submit my feedback and claim my reward at launch!"> 
								</div>
					
								
							</div>
							<!-- row -->
						</form>
					</div>
					<!-- contact-us-form -->
				</div>
				<!-- container -->
			</section>
			<!--Contact Section ======================-->

		<!-- Modal for Thank You Message -->
	<!-- Modal for Thank You Message -->
    <div id="thankYouModal" 
         class="modal" 
         style="display:none;position:fixed;z-index:1;left:0;top:0;width:100%;height:100%;overflow:auto;background-color:rgba(0,0,0,0.4);">
        <div style="background-color:#fefefe; color: #04000a; margin:15% auto;padding:20px;border:1px solid #888;width:80%;max-width:500px;text-align:center;">
            <p>Thank you for your feedback, you're helping shape the future of Mirage!</p>
            <button id="thankYouBtn" class="btn btn-gradient">Close</button>
        </div>
    </div>


  

		<!-- Footer ======================-->
		<footer class="footer-section footer-1 py-lg-50 py-40 mt-auto">
			<div class="container">	
				<div class="row gy-lg-0 gy-10 justify-content-between align-items-center text-center text-lg-start">
					<div class="col-lg-4 order-3 order-lg-1">
						<p class="mb-0 footer-nav">&copy; 2024 <a href="/" class="text-decoration-none" target="_blank">Mirage</a>. All rights Reserved.</p>
					</div>
					<div class="col-lg-4 order-1 order-lg-2">
						<a class="navbar-brand d-flex justify-content-center" href="index.html" aria-label="nav-brands">
							<img src="assets/images/global/logo.png" class="logo-light" alt="logo">
							<img src="assets/images/global/logo-dark.png" class="logo-dark" alt="logo">
						</a>
					</div>
					<div class="col-lg-4 order-2 order-lg-3">
						<ul class="footer-nav list-unstyled d-flex justify-content-center justify-content-lg-end gap-30 mb-0">
							<li class="nav-item">
								<a href="privacy.html" class="nav-link" aria-label="nav-links">Privacy Policy</a>
							</li>
							<li class="nav-item">
								<a href="conditions.html" class="nav-link" aria-label="nav-links">Terms & Conditions</a>
							</li>
							<li class="nav-item"></li>
						</ul>
					</div>
				</div>
				<!-- row -->
			</div>
			<!-- container -->			
		</footer>
		<!-- Footer ======================-->
		<div class="text-center set-icons-social">
			<a href="https://www.linkedin.com/company/miragemusic" target="_blank"><i class="fa-brands fa-linkedin"></i></a>
			<a href="https://x.com/MirageMusicApp" target="_blank"><i class="fa-brands fa-twitter"></i></a>
			<a href="https://www.youtube.com/@Mirage-v5z" target="_blank"><i class="fa-brands fa-youtube"></i></a>
			<a href="https://www.instagram.com/miragemusicapp" target="_blank"><i class="fa-brands fa-instagram"></i></a>
			<a href="https://www.tiktok.com/@miragemusicapp" target="_blank"><i class="fa-brands fa-tiktok"></i></a><br>
			<div>
				<p class="mb-0 footer-nav" style="font-size: 15px;">Powered By <a href="https://thewebgroup.in/" class="text-decoration-none" target="_blank">THE WEB</a></p>
			</div>
		</div>

		
		<!-- Scripts/Plugins ======================-->

			<script src="assets/js/jquery-3.7.0.min.js"></script>	
			<script src="assets/js/bootstrap.bundle.min.js"></script>	
			<script src="assets/js/jquery.magnific-popup.min.js"></script>	
			<script src="assets/js/swiper-bundle.min.js"></script>
			<!-- text-opacity -->
			<script src="assets/js/gsap.min.js"></script>
			<script src="assets/js/scrollTrigger.min.js"></script>
			<script src="assets/js/text-opacity.js"></script>
			<!-- text-opacity -->

			<!-- counter-up -->
			<script src="assets/js/odometer.js"></script>			
			<!-- counter-up -->				
			<script src="assets/js/countdown.js"></script>
			<script src="assets/js/scroll.js"></script>
			
			<!-- map -->			
			<script src="assets/js/leaflet.js"></script>
			<script src="assets/js/leaflet-routing-machine.min.js"></script>
			<script src="assets/js/leaflet-scripts.js"></script>
			<!-- map -->
			
			<script src="assets/js/scripts.js"></script>
		<!-- Scripts/Plugins ======================-->
	
		<!-- Firebase Initialization -->
<script>
        // Check if the PHP session triggered the modal
        document.addEventListener("DOMContentLoaded", () => {
            <?php if (!empty($_SESSION['show_modal']) && $_SESSION['show_modal']): ?>
                document.getElementById("thankYouModal").style.display = "block";
                <?php unset($_SESSION['show_modal']); ?>
            <?php endif; ?>

            // Close modal on button click
            document.getElementById("thankYouBtn").onclick = function() {
                document.getElementById("thankYouModal").style.display = "none";
            };

            // Close modal when clicking outside of it
            window.onclick = function(event) {
                const modal = document.getElementById("thankYouModal");
                if (event.target === modal) {
                    modal.style.display = "none";
                }
            };
        });
    </script>


	</body>

	

</html>