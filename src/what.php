<?php
session_start();

if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_token'])) {
    $token   = $_COOKIE['remember_token'];
    $xmlFile = 'xml/users.xml';

    if (file_exists($xmlFile)) {
        $xml = new DOMDocument();
        $xml->load($xmlFile);

        foreach ($xml->getElementsByTagName('user') as $user) {
            $tokenNode = $user->getElementsByTagName('remember_token')->item(0);
            if ($tokenNode && $tokenNode->nodeValue === $token) {
                $_SESSION['user_id'] = $user->getElementsByTagName('id')->item(0)->nodeValue;
                $_SESSION['email']   = $user->getElementsByTagName('email')->item(0)->nodeValue;
                $_SESSION['nume']    = $user->getElementsByTagName('nume')->item(0)->nodeValue;
                $_SESSION['rol']     = $user->getElementsByTagName('rol')->item(0)->nodeValue;
                break;
            }
        }
    }
}

// CITIRE XML CU XLINK - SIMPLU
$exhibitions = [
    [
        'titlu' => 'Expoziție Ștefan Șerban',
        'creator' => 'Ștefan Șerban',
        'video_id' => '8eGQqaHZf2Q'
    ],
    [
        'titlu' => 'Expoziție de debut Andrei Minovici',
        'creator' => 'Andrei Minovici',
        'video_id' => 'IWdGHaJNcYI'
    ]
];

// Dacă vrei să citești din XML:
$exhibitionsFile = 'xml/exhibitions.xml';
if (file_exists($exhibitionsFile)) {
    try {
        $xmlDoc = new DOMDocument();
        @$xmlDoc->load($exhibitionsFile); // @ pentru a ignora warnings
        
        $exhibitions = [];
        foreach ($xmlDoc->getElementsByTagName('exhibition') as $exhib) {
            $titlu = $exhib->getElementsByTagName('titlu')->item(0)?->nodeValue ?? '';
            $creator = $exhib->getElementsByTagName('creator')->item(0)?->nodeValue ?? '';
            $videoNode = $exhib->getElementsByTagName('video_url')->item(0);
            
            if ($videoNode) {
                $xlink_href = $videoNode->getAttributeNS('http://www.w3.org/1999/xlink', 'href') ?? '';
                
                // Extrage VIDEO_ID
                if (preg_match('/v=([a-zA-Z0-9_-]+)/', $xlink_href, $m)) {
                    $video_id = $m[1];
                } elseif (preg_match('/youtu\.be\/([a-zA-Z0-9_-]+)/', $xlink_href, $m)) {
                    $video_id = $m[1];
                } else {
                    $video_id = $xlink_href;
                }
                
                if ($titlu && $video_id) {
                    $exhibitions[] = [
                        'titlu' => $titlu,
                        'creator' => $creator,
                        'video_id' => $video_id
                    ];
                }
            }
        }
    } catch (Exception $e) {
        // Dacă XML-ul e invalid, folosesc default-ul de mai sus
    }
}

// CITIRE FORMULA MATHML DIN XML
$formula = null;
$formulasFile = 'xml/formulas.xml';
if (file_exists($formulasFile)) {
    try {
        $xmlFormulas = new DOMDocument();
        @$xmlFormulas->load($formulasFile);
        
        $mathElements = $xmlFormulas->getElementsByTagName('math');
        if ($mathElements->length > 0) {
            $formula = $xmlFormulas->saveXML($mathElements->item(0));
        }
    } catch (Exception $e) {
        // Dacă XML-ul e invalid, formula rămâne null
    }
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

<!--Sidebar-->
<section id="sidebar">
    <div class="inner">
        <nav>
            <ul>
                <li><a href="index.php">Start</a></li>
                <li><a href="who.php">Galerie</a></li>
                <li><a href="what.php">Scop</a></li>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="contact.php">Contact</a></li>
                    <?php if ($_SESSION['rol'] == 'admin'): ?>
                        <li><a href="admin.php">Panou Admin</a></li>
                    <?php endif; ?>
                    <li><a href="logout_confirm.php">Delogare</a></li>
                <?php else: ?>
                    <li><a href="get.php">Înregistrare / Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</section>  

		<!-- Wrapper -->
			<div id="wrapper">

				<!-- Two -->
					<section id="two" class="wrapper style3 fade-up">
						<div class="inner">
							<h2>Scopul galeriei noastre online</h2>
							<div style="text-align: center; margin-bottom: 30px;">
								 <svg width="140" height="140" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg" aria-label="Decorative art icon" role="img">
									 <rect x="8" y="8" width="48" height="48" rx="4" ry="4" fill="#fef6f9" stroke="#b57291" stroke-width="2"/>
									 <path d="M16 20 C20 15, 28 25, 32 20 S44 18, 48 24" stroke="#e38fb9" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
									 <circle cx="24" cy="32" r="4" fill="#e9b2c7"/>
									 <circle cx="40" cy="38" r="3" fill="#f4c2c2"/>
									 <path d="M20 44 Q32 34, 44 44" stroke="#d48cab" stroke-width="1.5" fill="none" stroke-linecap="round"/>
								</svg>
							</div>
							<p>Prin prezentarea unei selecții lunare de lucrări, ne propunem să oferim vizibilitate creatorilor din diverse domenii artistice, încurajând diversitatea stilistică și expresivă. Fiecare expoziție virtuală este gândită să aducă în prim-plan noi talente, contribuind la consolidarea unei comunități creative active și vizibile.
Galeria se actualizează lunar, oferind o oportunitate constantă pentru artiști de a-și expune lucrările și de a se face cunoscuți în mediul online.
</p>
							<div class="features">
								
								<!-- XLINK HYPERLINKS DIN XML -->
								<?php foreach ($exhibitions as $exhib): ?>
									<section>
										<span class="icon solid major fa-play-circle"></span>
										<h3><?php echo htmlspecialchars($exhib['titlu']); ?></h3>
										<p style="font-size: 0.9em; color: #666;">👤 <?php echo htmlspecialchars($exhib['creator']); ?></p>
										
										<!-- XLink Hyperlink din exhibitions.xml -->
										<iframe width="300" height="169" 
											src="https://www.youtube.com/embed/<?php echo htmlspecialchars($exhib['video_id']); ?>" 
											title="YouTube video player" 
											frameborder="0" 
											allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
											referrerpolicy="strict-origin-when-cross-origin" 
											allowfullscreen>
										</iframe>
									</section>
								<?php endforeach; ?>

								<!-- Canva1 -->
								<section>
                            <span class="icon solid major fa-paint-brush"></span>
                            <h3>Încearcă să prinzi cercul!</h3>
                            <div class="canvas-container">
                                <canvas id="canvas1" width="400" height="400"></canvas>
                                <p class="canvas-description">Click și trage pentru a plimba cercul.</p>
                            </div>
                        </section>

						<!--Canva2-->
                        <section>
                            <span class="icon solid major fa-paint-brush"></span>
                            <h3>Mesaj ascuns</h3>
                            <div class="canvas-container">
                                <canvas id="canvas2" width="400" height="400"></canvas>
                                <p class="canvas-description">Click pentru a descoperi mesajul ascuns.</p>
                            </div>
                        </section>

							</div>

							<div style="display: flex; align-items: center; gap: 30px; flex-wrap: wrap; justify-content: center;">
  
  <!-- SVG -->
  <div style="text-align: center;">
    <h4>Design & Arta</h4>
    <svg width="60" height="60" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg" aria-label="Gallery icon" role="img">
      <path d="M32 4C17 4 4 17 4 32s13 28 28 28c3 0 6-1 7-4s-2-7-2-10 2-6 6-6 7 2 10 2 4-4 4-7C60 17 47 4 32 4z" fill="#fcd6e5" stroke="#e38fb9" stroke-width="2"/>
      <circle cx="20" cy="20" r="3" fill="#f06292"/>
      <circle cx="28" cy="30" r="3" fill="#ba68c8"/>
      <circle cx="40" cy="25" r="3" fill="#4db6ac"/>
      <circle cx="35" cy="40" r="3" fill="#ffd54f"/>
    </svg>
  </div>

  <!-- FORMULA MATHML -->
  <div style="text-align: center;">
    <h4>Raportul de Aur (φ)</h4>
    <?php if ($formula): ?>
      <?php echo $formula; ?>
      <p style="font-size: 0.9em; color: #666; margin-top: 10px;">Proporție folosită în artă și design</p>
    <?php endif; ?>
  </div>

  <!-- BUTON -->
  <div>
    <ul class="actions">
      <li><a href="https://www.youtube.com/@TVPlusSuceavaHD" class="button">Learn more</a></li>
    </ul>
  </div>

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
            </a>
        </div>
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
			<script src="assets/js/canvas.js"></script>

	</body>
</html>