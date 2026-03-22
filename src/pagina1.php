<?php
session_start();

if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_token'])) {
    $token = $_COOKIE['remember_token'];
    $xml = simplexml_load_file("xml/users.xml");

    foreach ($xml->user as $user) {
        if ((string)$user->remember_token === $token) {
            $_SESSION['user_id'] = (string)$user->id;
            $_SESSION['email']   = (string)$user->email;
            $_SESSION['nume']    = (string)$user->nume;
            $_SESSION['rol']     = (string)$user->rol;
            break;
        }
    }
}

if (!isset($_SESSION['user_id'])) {
    header("Location: get.php");
    exit();
}
?>

<!DOCTYPE HTML>
<html>
	<head>
		<title>Hyperspace by HTML5 UP</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
		<link rel="stylesheet" href="assets/css/main.css" />
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
		<noscript><link rel="stylesheet" href="assets/css/noscript.css" /></noscript>
	</head>
	<body class="is-preload">

		<!-- Sidebar -->
		<!--<section id="sidebar">
			<div class="inner">
				<nav>
					<ul>
					    <li><a href="index.php">Start</a></li>
						<li><a href="who.php">Galerie</a></li>
						<li><a href="what.php">Scop</a></li>
						<li><a href="pagina1.php">Înregistrare</a></li>
					</ul>
				</nav>
			</div>
		</section>-->

		<section id="sidebar">
    <div class="inner">
        <nav>
            <ul>
                <li><a href="index.php">Start</a></li>
                <li><a href="who.php">Galerie</a></li>
                <li><a href="what.php">Scop</a></li>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- Dacă utilizatorul este logat, nu mai trebuie să îl trimiți pe pagina de înregistrare -->
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="logout_confirm.php">Delogare</a></li>
                <?php else: ?>
                    <!-- Dacă nu este logat, trimite-l pe get.php pentru înregistrare/login -->
                    <li><a href="get.php">Înregistrare / Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</section>

		<!-- Wrapper -->
		<div id="wrapper">
			
			<!-- Three -->
			<section id="three" class="wrapper style1 fade-up">
				<div class="inner">
					<h2>Bine ai venit, <?php echo $_SESSION['nume']; ?>!</h2>
					<p>Te-ai autentificat cu succes!</p>

					<div class="split style1">
						<section>
							<!-- Aici poate fi orice alt conținut al paginii  -->
							<p>Poți începe să explorezi pagina și să vezi ofertele noastre!</p>
						</section>
						
						<section>
							<ul class="contact">
								<li>
									<h3>Addresa</h3>
									<span>strada Principală, nr. 41<br />
										sat Cojocăreni, com. Zamostea<br />
										Suceava, România</span>
								</li>
								<li>
									<h3>Email</h3>
									<a href="https://mail.google.com/mail/?view=cm&fs=1&to=erisaandreea@gmail.com" target="_blank">Trimite-mi un email</a>
								</li>
								<li>
									<h3>Telefon</h3>
									<span>(+40) 756 895 345</span>
								</li>
								<li>
									<h3>Social</h3>
									<ul class="icons">
										<li><a href="https://www.facebook.com/erisaandreea.cumparatu" class="icon brands fa-facebook-f" target="_blank"><span class="label">Facebook</span></a></li>
										<li><a href="https://www.instagram.com/erisaandreea/" class="icon brands fa-instagram" target="_blank"><span class="label">Instagram</span></a></li>
										<li><a href="https://wa.me/40712345678" class="icon brands fa-whatsapp" target="_blank"><span class="label">WhatsApp</span></a></li>
									</ul>
								</li>
							</ul>
						</section>
					</div>
				</div>
			</section>
		</div>

		<!-- Footer -->
		<footer id="footer" class="wrapper style1-alt">
			<div class="inner">
				<ul class="menu">
					<li>&copy; Untitled. All rights reserved.</li>
					<li>Design: <a href="https://www.instagram.com/cioco_art/" target="_blank">Erisa-Andreea</a></li>
					<li><a href="https://www.facebook.com/erisaandreea.cumparatu" class="fa fa-facebook" target="_blank"></a></li>
					<li><a href="https://www.instagram.com/erisaandreea/" class="fa fa-instagram" target="_blank"></a></li>
					<li><a href="https://www.facebook.com/sharer/" class="fa fa-thumbs-up" target="_blank"></a></li>
					<li><a href="https://www.facebook.com/sharer/" class="fa fa-share-alt" target="_blank"></a></li>
				</ul>
			</div>
		</footer>

		<!-- Google Maps -->
		<div id="googleMap" style="width:100%;height:400px;"></div>
		<script>
			function myMap() {
				var mapProp = {
					center: new google.maps.LatLng(47.1743589, 27.571504),
					zoom: 19,
				};
				var map = new google.maps.Map(document.getElementById("googleMap"), mapProp);
			}
		</script>
		<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAV1NM5U4vG-Wqow9mqMVB3C6nrQexDsq0&callback=myMap"></script>

		<!-- Scripts -->
		<script src="assets/js/jquery.min.js"></script>
		<script src="assets/js/jquery.scrollex.min.js"></script>
		<script src="assets/js/jquery.scrolly.min.js"></script>
		<script src="assets/js/browser.min.js"></script>
		<script src="assets/js/breakpoints.min.js"></script>
		<script src="assets/js/util.js"></script>
		<script src="assets/js/main.js"></script>

	</body>
</html>