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


		<!-- Wrapper -->
		<div id="wrapper">
			
			<!-- Three -->
			<section id="three" class="wrapper style1 fade-up">
				<div class="inner">
                <?php

class Donatie {
    private string $nume;
    private string $email;
    private string $metoda;
    private int $suma;

    public function __construct(string $nume, string $email, string $metoda, int $suma) {
        $this->nume = $nume;
        $this->email = $email;
        $this->metoda = $metoda;
        $this->suma = $suma;
    }

    //  Metoda 1: Validare date
    public function validare(): bool {
        return filter_var($this->email, FILTER_VALIDATE_EMAIL)
            && in_array($this->metoda, ['card', 'paypal'])
            && $this->suma > 0;
    }

    //  Metoda 2: Returnează suma
    public function getSuma(): int {
        return $this->suma;
    }

    // Metodă ajutătoare: Returnează toate datele sub formă de array
    public function getDate(): array {
        return [
            'nume' => htmlspecialchars($this->nume),
            'email' => htmlspecialchars($this->email),
            'metoda' => htmlspecialchars($this->metoda),
            'suma' => $this->suma
        ];
    }
}

class ProcesatorDonatie {
    //  Metoda 3: Procesare principală
    public function procesare(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
            isset($_POST['name'], $_POST['email'], $_POST['payment_method'], $_POST['donatie'])) {

            $donatie = new Donatie(
                trim($_POST['name']),
                trim($_POST['email']),
                $_POST['payment_method'],
                (int) $_POST['donatie']
            );

            if ($donatie->validare()) {
                $this->afisareConfirmare($donatie);
            } else {
                echo "<p style='color:red;'>Date invalide. Verifică formularul.</p>";
            }
        } else {
            echo "<p style='color:red;'>Formularul nu a fost completat.</p>";
        }
    }

    //  Metoda 4: Afișare confirmare + buton
    public function afisareConfirmare(Donatie $donatie): void {
        $info = $donatie->getDate();
        echo "<p>Plată înregistrată cu succes!</p>";
        echo "<h2> Mulțumim pentru donație!</h2>";
        echo "<p><strong>Nume:</strong> {$info['nume']}</p>";
        echo "<p><strong>Email:</strong> {$info['email']}</p>";
        echo "<p><strong>Metodă de plată:</strong> {$info['metoda']}</p>";
        echo "<p><strong>Suma donată:</strong> {$info['suma']} RON</p>";

        // Buton de întoarcere la galerie
        echo '<br><br><a href="who.php" style="display: inline-block; padding: 10px 20px; background-color:rgb(195, 12, 208); color: white; text-decoration: none; border-radius: 5px;">Înapoi la Galerie</a>';
    }
}

$procesator = new ProcesatorDonatie();
$procesator->procesare();
?>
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