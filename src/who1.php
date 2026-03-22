<?php
session_start();

// Verificăm dacă utilizatorul este autentificat
if (!isset($_SESSION['user_id'])) {
    header('Location: get.php');
    exit;
}

$usersXml  = 'xml/users.xml';
$imagesXml = 'xml/images.xml';
$userId    = $_SESSION['user_id'];

$userData            = ['artwork_filename' => ''];
$fileAlreadyUploaded = false;

// Citim artwork_filename din users.xml
if (file_exists($usersXml)) {
    $xml = new DOMDocument();
    $xml->load($usersXml);

    foreach ($xml->getElementsByTagName('user') as $user) {
        $idNode = $user->getElementsByTagName('id')->item(0);
        if ($idNode && $idNode->nodeValue == $userId) {
            $artNode = $user->getElementsByTagName('artwork_filename')->item(0);
            $artVal  = $artNode ? trim($artNode->nodeValue) : '';
            $userData['artwork_filename'] = $artVal;
            $fileAlreadyUploaded = !empty($artVal);
            break;
        }
    }
}

// Citim toate imaginile din images.xml
$imagini = [];
if (file_exists($imagesXml)) {
    $xmlImg = new DOMDocument();
    $xmlImg->load($imagesXml);

    foreach ($xmlImg->getElementsByTagName('imagine') as $img) {
        $linkEl  = $img->getElementsByTagName('link')->item(0);
        $imagini[] = [
            'titlu'      => $img->getElementsByTagName('titlu')->item(0)->nodeValue,
            'descriere'  => $img->getElementsByTagName('descriere')->item(0)->nodeValue,
            'imagine'    => $img->getElementsByTagName('fisier')->item(0)->nodeValue,
            'link_pagina'=> $linkEl ? $linkEl->nodeValue : '',
        ];
    }
}
?>

<!DOCTYPE HTML>
<html>
<head>
    <title>Arta ta - Galerie</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
    <link rel="stylesheet" href="assets/css/main.css" />
</head>
<body>

    <!-- Sidebar -->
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

        <!-- One -->
        <section id="one" class="wrapper style2 spotlights">
            <?php foreach ($imagini as $imagine): ?>
            <section>
                <img src="uploads/gallery/<?php echo htmlspecialchars($imagine['imagine']); ?>"
                     alt="<?php echo htmlspecialchars($imagine['titlu']); ?>"
                     style="max-width: 30%; height: auto; display: block; margin: 0 auto;" />
                <div class="content">
                    <div class="inner">
                        <h2><?php echo htmlspecialchars($imagine['titlu']); ?></h2>
                        <p><?php echo htmlspecialchars($imagine['descriere']); ?></p>
                        <ul class="actions">
                            <li><a href="<?php echo htmlspecialchars($imagine['link_pagina']); ?>" class="button">Learn more</a></li>
                        </ul>
                    </div>
                </div>
            </section>
            <?php endforeach; ?>
        </section>

        <!-- Arta ta -->
        <section class="wrapper style3 fade-up">
            <div class="inner">
                <h2>Ai încărcat deja un fișier!</h2>
                <?php if ($fileAlreadyUploaded): ?>
                    <p>Ai încărcat următorul tablou:</p>
                    <img src="uploads/artwork/<?php echo htmlspecialchars($userData['artwork_filename']); ?>" alt="Tabloul încărcat" style="max-width: 40%; height: auto;">
                    <p>Felicitări pentru că ai contribuit cu arta ta și mulțumim pentru colaborare. Te vom contacta curând.</p>
                <?php else: ?>
                    <p>Nu ai încărcat încă un fișier. Te poți întoarce la pagina principală pentru a încerca din nou.</p>
                <?php endif; ?>
            </div>
        </section>

    </div>

    <!-- Footer -->
    <footer id="footer">
        <div class="inner">
            <ul class="menu">
                <li>&copy; Untitled. All rights reserved.</li>
                <li>Design: <a href="https://www.instagram.com/cioco_art/" target="_blank">Erisa-Andreea</a></li>
            </ul>
        </div>
    </footer>

</body>
</html>