<!DOCTYPE html>
<html lang="en">
	<head>
	  <meta charset="UTF-8" />
	  <meta name="viewport" content="width=device-width, initial-scale=1" />
	  <title>Kepakaran Wakaf</title>
		   <link rel="shortcut icon" href="https://www.ywm.gov.my/themes/orange/assets/img/logo.png" type="image/x-icon">
			<link rel="icon" href="https://www.ywm.gov.my/themes/orange/assets/img/logo.png" type="image/x-icon">
			<!--    <link rel="icon" type="image/png" href="https://www.ywm.gov.my/themes/orange/assets/images/october.png">-->
			<link href="https://www.ywm.gov.my/combine/128870bb9f3518df65021f6890c5a4fc-1728965108" rel="stylesheet">

			<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">
			<link rel="stylesheet" href="index.css">
			<link rel="stylesheet" href="nav.css">
		<style>
			nav {
			flex-grow: 1;
			margin-left: 2rem;
		}
		
		nav ul {
			list-style: none;
			padding: 0;
			margin: 0;
			display: flex;
			gap: 2rem;
			text-decoration: none;
		}
		
		nav ul li a {
			color: gray;
			font-weight: 600;
			font-size: 0.95rem;
			transition: color 0.25s ease;
			text-decoration: none;
		}

		nav ul li a:hover,
		nav ul li a:focus {
			color: #333;
			text-decoration: none;
			outline: none;
		}	
		</style>
	</head>
	
	<body>
	
		<!-- Header -->
		 <header class="site-header" role="banner">
            <?php include("index_header.php");?>
        </header>  
	  
		<!-- Picture Carousel -->
		<div class="main-section">
			<div class="carousel" aria-label="Image Carousel">
				<div class="carousel-track">
					<div class="carousel-slide">
					  <img src="images/mosq1.jpg?auto=format&fit=crop&w=800&q=80" alt="Mosque" />
					</div>
				
					<div class="carousel-slide">
					  <img src="images/house3.jpg?auto=format&fit=crop&w=800&q=80" alt="Quran" />
					</div>
				
					<div class="carousel-slide">
					  <img src="images/house1.jpg?auto=format&fit=crop&w=800&q=80" alt="House" />
					</div>
				</div>
			  
			</div>
			
			<!-- Text Carousel -->
			<div class="text-section">
				<h1>KEPAKARAN WAKAF</h1>
					<p>Kerjasama pakar dalam Kepakaran Wakaf Negara membolehkan penganugerahan kecekapan dalam projek yang mempunyai kepentingan nasional. Pada masa yang sama, ia memupuk pembangunan masyarakat yang lebih cemerlang.</p>
					<br><p><a href="signup.php" class="button">SERTAI SEKARANG</a></p>
			</div>
		</div>
		
		<!-- Carousel Javascript -->
		<script>
			(function () {
				const track = document.querySelector('.carousel-track');
				const slides = Array.from(track.children);
				let currentIndex = 0;
				const slideCount = slides.length;
				function moveToSlide(index) {
					track.style.transform = `translateX(-${index * 100}%)`;
				}
			  
				// Auto slide every 4 seconds
				setInterval(() => {
					currentIndex = (currentIndex + 1) % slideCount;
					moveToSlide(currentIndex);
				}, 4000);
			})();
		</script>

		<!-- Point Section -->
		<main>
			<section class="points-section" aria-label="Key points with icons">
				
				<article class="point-card" tabindex="0">
					<svg class="point-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
						<path d="M9 16.172L4.414 11.586 3 13l6 6 12-12-1.414-1.414z"/>
					</svg>
					
					<h2 class="point-title">PANDUAN PRAKTIKAL UNTUK MENAWARKAN KEPAKARAN ANDA SEBAGAI WAKAF UNTUK MANFAAT KOMUNITI</h2>
				</article>
				
				<article class="point-card" tabindex="0">
					<svg class="point-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
						<path d="M9 16.172L4.414 11.586 3 13l6 6 12-12-1.414-1.414z"/>
					</svg>
					
					<h2 class="point-title">TAWARKAN KEPAKARAN ANDA SEBAGAI SUMBANGAN</h2>
				</article>
				
				<article class="point-card" tabindex="0">
					<svg class="point-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
						<path d="M9 16.172L4.414 11.586 3 13l6 6 12-12-1.414-1.414z"/>
					</svg>
					
					<h2 class="point-title">DAFTAR KEPAKARAN ANDA PADA PLATFOM DIGITAL UNTUK PEMETAAN PROFESIONAL</h2>
				</article>
				
			</section>
		</main>
		
		<!-- Picture Section -->
		<div class="main-section">
			<section class="photo-description-section" aria-label="Photo with description">
				
					<div class="photo-description-text" tabindex="0">
						<h2 style="color:#2c3e50; margin-bottom: 8px;">KENALI KAMI</h2>
						<p>
						  Sertai Yayasan Wakaf Malaysia dalam memperkasakan pembangunan negara! Kami sedang mengumpulkan rangkaian profesional yang berdedikasi untuk mewakafkan kepakaran mereka dalam projek wakaf yang memberi manfaat kepada masyarakat dan generasi akan datang
						</p>
					</div>
					
					<img src="images/quran1.jpg?auto=format&fit=crop&w=800&q=80" alt="Q" />
					
			</section>
		</div>
		
	</body>
</html>
