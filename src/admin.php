<?php
session_start();

// Verificăm dacă utilizatorul este autentificat și are rolul de admin
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] != 'admin') {
    // Dacă nu este logat sau nu este administrator, redirecționează-l către pagina principală
    header("Location: index.php");
    exit();
}
?>


<!DOCTYPE HTML>
<html>
<head>
    <title>Admin Dashboard</title>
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
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="admin.php">Panou Admin</a></li>
                    <li><a href="logout_confirm.php">Delogare</a></li>
                </ul>
            </nav>
        </div>
    </section>

    <!-- Wrapper -->
    <div id="wrapper">

        <!-- Intro Admin -->
        <section id="intro" class="wrapper style1 fullscreen fade-up">
            <div class="inner">
                <h1>Panou Admin</h1>
                <p>Gestionați utilizatorii, vizualizați activitatea și efectuați modificările necesare pe site.</p>
                <ul class="actions">
                    <li><a href="manage_users.php" class="button scrolly">Gestionați Utilizatorii</a></li>
                    <li><a href="upload_image.php" class="button scrolly">Setări Site</a></li>
                </ul>
            </div>
        </section>

        <!-- Admin Content -->
       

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