<?php
session_start();

// Verificăm auto-login dacă sesiunea nu există, dar avem tokenul în cookie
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
?>



<!DOCTYPE HTML>
<!--
	Hyperspace by HTML5 UP
	html5up.net | @ajlkn
	Free for personal and commercial use under the CCA 3.0 license (html5up.net/license)
-->
<html>
	<head>
		<title>Hyperspace by HTML5 UP</title>
		<link rel="stylesheet" href="assets/css/main.css" />
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
		<noscript><link rel="stylesheet" href="assets/css/noscript.css" /></noscript>


		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
	</head>
	<body class="is-preload">
	
		<!-- Sidebar -->

		<section id="sidebar">
    <div class="inner">
        <nav>
            <ul>
                <li><a href="index.php">Start</a></li>
                <li><a href="who.php">Galerie</a></li>
                <li><a href="what.php">Scop</a></li>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- Dacă utilizatorul este logat -->
                    <li><a href="contact.php">Contact</a></li>

					<!-- Verificăm dacă utilizatorul este admin -->
                    <?php if ($_SESSION['rol'] == 'admin'): ?>
                        <li><a href="admin.php">Panou Admin</a></li> <!-- Panoul Admin -->
                    <?php endif; ?>
                    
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

				<!-- Intro -->
					<section id="intro" class="wrapper style1 fullscreen fade-up">
						<div class="inner">
							<h1>Culoare. Emoție. Adevăr.</h1>
							<p>Această galerie online prezintă o selecție de lucrări originale și personale, create de-a lungul anilor. Fiecare piesă reflectă viziunea artistică și evoluția mea, fiind rezultatul unui proces creativ continuu și autentic.</p>
							<ul class="actions">
								<li><a href="who.php" class="button scrolly">Descoperă</a></li>
							</ul>
						</div>
					</section>

					

				
		<!-- Footer -->
			<footer id="footer" class="wrapper style1-alt">
				<div class="inner">
					<ul class="menu">
						<li>&copy; Untitled. All rights reserved.</li>
						<li>Design: <a href="https://www.instagram.com/cioco_art/" target="_blank"> Erisa-Andreea</a></li>
						<li><a href="https://www.facebook.com/erisaandreea.cumparatu" class="fa fa-facebook" target="_blank"></a></li>
						<li><a href="https://www.instagram.com/erisaandreea/" class="fa fa-instagram" target="_blank"></a></li>
						<li><a href="https://www.facebook.com/sharer/" class="fa fa-thumbs-up" target="_blank"></a></li>
						<li><a href="https://www.facebook.com/sharer/" class="fa fa-share-alt" target="_blank"></a></li>


					</ul>
				</div>
			</footer>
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