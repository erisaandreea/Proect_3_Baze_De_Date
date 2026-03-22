<?php
session_start();

// Verificăm dacă utilizatorul este autentificat și are rolul de admin
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] != 'admin') {
    header("Location: index.php");
    exit();
}

$uploadSuccess = false;
$uploadErrors = [];

$xmlFile = 'xml/images.xml';

// Funcție: obține next ID
function getNextId($xmlDoc) {
    $maxId = 0;
    foreach ($xmlDoc->getElementsByTagName('imagine') as $img) {
        $idNode = $img->getElementsByTagName('id')->item(0);
        if ($idNode) {
            $id = (int)$idNode->nodeValue;
            if ($id > $maxId) $maxId = $id;
        }
    }
    return $maxId + 1;
}

// Funcție: formatare XML cu indentare
function formatXML($filePath) {
    $dom = new DOMDocument("1.0");
    $dom->preserveWhiteSpace = false;
    $dom->formatOutput = true;
    $dom->load($filePath);
    $dom->save($filePath);
}

// 🔥 PROCESARE ADĂUGARE IMAGINE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_image'])) {
    $titlu       = $_POST['titlu'];
    $descriere   = $_POST['descriere'];
    $link_pagina = $_POST['link_pagina'];

    if (isset($_FILES['imagine']) && $_FILES['imagine']['error'] === 0) {
        $allowed  = ['image/jpeg', 'image/png', 'image/webp'];
        $fileType = $_FILES['imagine']['type'];

        if (!in_array($fileType, $allowed)) {
            $uploadErrors[] = "Fișierul trebuie să fie JPEG, PNG sau WebP.";
        }
        if ($_FILES['imagine']['size'] > 5 * 1024 * 1024) {
            $uploadErrors[] = "Imaginea este prea mare. Maxim 5MB.";
        }

        if (empty($uploadErrors)) {
            $dir = 'uploads/gallery/';
            if (!is_dir($dir)) {
                mkdir($dir, 0777, true);
            }

            $filename = uniqid() . '_' . basename($_FILES['imagine']['name']);
            $filepath = $dir . $filename;

            if (move_uploaded_file($_FILES['imagine']['tmp_name'], $filepath)) {
                // 🔥 FOLOSESC DOMDOCUMENT PENTRU A EVITA DUPLICATE XLINK
                $xmlDoc = new DOMDocument();
                $xmlDoc->load($xmlFile);
                
                $newId = getNextId($xmlDoc);

                // Crează <imagine>
                $nouImag = $xmlDoc->createElement('imagine');

                $id = $xmlDoc->createElement('id', $newId);
                $nouImag->appendChild($id);

                $fisier = $xmlDoc->createElement('fisier', htmlspecialchars($filename));
                $nouImag->appendChild($fisier);

                $titluEl = $xmlDoc->createElement('titlu', htmlspecialchars($titlu));
                $nouImag->appendChild($titluEl);

                $descriereEl = $xmlDoc->createElement('descriere', htmlspecialchars($descriere));
                $nouImag->appendChild($descriereEl);

                // 🔥 XLINK CU NAMESPACE CORECT (fără duplicate!)
                $linkEl = $xmlDoc->createElement('link', htmlspecialchars($link_pagina));
                $linkEl->setAttributeNS('http://www.w3.org/1999/xlink', 'xlink:type', 'simple');
                $linkEl->setAttributeNS('http://www.w3.org/1999/xlink', 'xlink:href', htmlspecialchars($link_pagina));
                $nouImag->appendChild($linkEl);

                // Adaugă ÎNAINTE de <matematica>
                $matematicaNode = $xmlDoc->getElementsByTagName('matematica')->item(0);
                if ($matematicaNode) {
                    $matematicaNode->parentNode->insertBefore($nouImag, $matematicaNode);
                } else {
                    $xmlDoc->documentElement->appendChild($nouImag);
                }

                $xmlDoc->save($xmlFile);
                
                // 🔥 FORMATARE DUPĂ SALVARE
                formatXML($xmlFile);
                
                $uploadSuccess = true;
            } else {
                $uploadErrors[] = "Eroare la încărcarea fișierului.";
            }
        }
    } else {
        $uploadErrors[] = "Selectează o imagine.";
    }
}

// 🔥 PROCESARE EDITARE IMAGINE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_image'])) {
    $id          = $_POST['id'];
    $titlu       = $_POST['titlu'];
    $descriere   = $_POST['descriere'];
    $link_pagina = $_POST['link_pagina'];

    $xmlDoc = new DOMDocument();
    $xmlDoc->load($xmlFile);
    $targetNode = null;

    foreach ($xmlDoc->getElementsByTagName('imagine') as $img) {
        $idNode = $img->getElementsByTagName('id')->item(0);
        if ($idNode && $idNode->nodeValue == $id) {
            $targetNode = $img;
            break;
        }
    }

    if ($targetNode) {
        // Actualizează text nodes
        $titluNode = $targetNode->getElementsByTagName('titlu')->item(0);
        if ($titluNode) $titluNode->nodeValue = htmlspecialchars($titlu);

        $descriereNode = $targetNode->getElementsByTagName('descriere')->item(0);
        if ($descriereNode) $descriereNode->nodeValue = htmlspecialchars($descriere);

        // Actualizează link cu XLink (fără duplicate!)
        $linkNode = $targetNode->getElementsByTagName('link')->item(0);
        if ($linkNode) {
            $linkNode->nodeValue = htmlspecialchars($link_pagina);
            $linkNode->setAttributeNS('http://www.w3.org/1999/xlink', 'xlink:type', 'simple');
            $linkNode->setAttributeNS('http://www.w3.org/1999/xlink', 'xlink:href', htmlspecialchars($link_pagina));
        }

        if (isset($_FILES['imagine']) && $_FILES['imagine']['error'] === 0) {
            $allowed  = ['image/jpeg', 'image/png', 'image/webp'];
            $fileType = $_FILES['imagine']['type'];

            if (!in_array($fileType, $allowed)) {
                $uploadErrors[] = "Fișierul trebuie să fie JPEG, PNG sau WebP.";
            }
            if ($_FILES['imagine']['size'] > 5 * 1024 * 1024) {
                $uploadErrors[] = "Imaginea este prea mare. Maxim 5MB.";
            }

            if (empty($uploadErrors)) {
                $dir = 'uploads/gallery/';
                if (!is_dir($dir)) {
                    mkdir($dir, 0777, true);
                }

                $fisierNode = $targetNode->getElementsByTagName('fisier')->item(0);
                $oldPath = $dir . $fisierNode->nodeValue;
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }

                $filename = uniqid() . '_' . basename($_FILES['imagine']['name']);
                $filepath = $dir . $filename;

                if (move_uploaded_file($_FILES['imagine']['tmp_name'], $filepath)) {
                    $fisierNode->nodeValue = htmlspecialchars($filename);
                } else {
                    $uploadErrors[] = "Eroare la încărcarea fișierului.";
                }
            }
        }

        if (empty($uploadErrors)) {
            $xmlDoc->save($xmlFile);
            
            // 🔥 FORMATARE DUPĂ SALVARE
            formatXML($xmlFile);
            
            $uploadSuccess = true;
        }
    }
}

// 🔥 PROCESARE ȘTERGERE IMAGINE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_image'])) {
    $id = $_POST['id'];
    
    $xmlDoc = new DOMDocument();
    $xmlDoc->load($xmlFile);

    $imagini = $xmlDoc->getElementsByTagName('imagine');
    for ($i = $imagini->length - 1; $i >= 0; $i--) {
        $imgNode = $imagini->item($i);
        $idNode = $imgNode->getElementsByTagName('id')->item(0);
        if ($idNode && $idNode->nodeValue == $id) {
            // Ștergem fișierul fizic
            $fisierNode = $imgNode->getElementsByTagName('fisier')->item(0);
            if ($fisierNode) {
                $oldPath = 'uploads/gallery/' . $fisierNode->nodeValue;
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            // Ștergem nodul din XML
            $imgNode->parentNode->removeChild($imgNode);
            break;
        }
    }

    $xmlDoc->save($xmlFile);
    
    // 🔥 FORMATARE DUPĂ SALVARE
    formatXML($xmlFile);
    
    $uploadSuccess = true;
}

// 🔥 CITIRE IMAGINI PENTRU TABEL
$images = [];
if (file_exists($xmlFile)) {
    $xmlDoc = new DOMDocument();
    $xmlDoc->load($xmlFile);
    
    foreach ($xmlDoc->getElementsByTagName('imagine') as $img) {
        $id = $img->getElementsByTagName('id')->item(0)?->nodeValue ?? '';
        $titlu = $img->getElementsByTagName('titlu')->item(0)?->nodeValue ?? '';
        $descriere = $img->getElementsByTagName('descriere')->item(0)?->nodeValue ?? '';
        $fisier = $img->getElementsByTagName('fisier')->item(0)?->nodeValue ?? '';
        $linkNode = $img->getElementsByTagName('link')->item(0);
        $link_pagina = $linkNode?->nodeValue ?? '';

        $images[] = [
            'id'          => $id,
            'titlu'       => $titlu,
            'descriere'   => $descriere,
            'imagine'     => $fisier,
            'link_pagina' => $link_pagina,
        ];
    }
}
?>

<!DOCTYPE HTML>
<html>
<head>
    <title>Admin - Încărcare și Editare Imagini</title>
    <link rel="stylesheet" href="assets/css/main.css" />
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
                <li><a href="contact.php">Contact</a></li>
                <li><a href="admin.php">Panou Admin</a></li>
                <li><a href="logout_confirm.php">Delogare</a></li>
            </ul>
        </nav>
    </div>
</section>

<!-- Wrapper -->
<div id="wrapper">

    <section class="wrapper style1 fullscreen fade-up">
        <div class="inner">
            <h1>Adaugă sau Editează Imagini</h1>

            <?php if ($uploadSuccess): ?>
                <p><strong style="color:green;">Operațiunea a fost realizată cu succes!</strong></p>
            <?php endif; ?>

            <?php if (!empty($uploadErrors)): ?>
                <ul style="color:red;">
                    <?php foreach ($uploadErrors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <!-- Form pentru adăugarea unei noi imagini -->
            <form method="POST" enctype="multipart/form-data">
                <h2>Adăugați o Imagine Nouă</h2>
                <div class="field">
                    <label for="titlu">Titlu</label>
                    <input type="text" name="titlu" id="titlu" required>
                </div>
                <div class="field">
                    <label for="descriere">Descriere</label>
                    <textarea name="descriere" id="descriere" rows="4" required></textarea>
                </div>
                <div class="field">
                    <label for="link_pagina">Link Pagina</label>
                    <input type="text" name="link_pagina" id="link_pagina" required>
                </div>
                <div class="field">
                    <label for="imagine">Imagine</label>
                    <input type="file" name="imagine" id="imagine" accept="image/*" required>
                </div>
                <input type="submit" name="add_image" value="Încarcă Imagine" class="button primary" />
            </form>

            <!-- Tabel pentru editarea imaginilor existente -->
            <h2>Editează Imaginile Existente</h2>
            <table>
                <thead>
                    <tr>
                        <th>Titlu</th>
                        <th>Descriere</th>
                        <th>Imagine</th>
                        <th>Link Pagina</th>
                        <th>Acțiuni</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($images as $image): ?>
                    <tr>
                        <form method="POST" enctype="multipart/form-data">
                            <td><input type="text" name="titlu" value="<?= htmlspecialchars($image['titlu']) ?>" required></td>
                            <td><textarea name="descriere" rows="4" required><?= htmlspecialchars($image['descriere']) ?></textarea></td>
                            <td>
                                <img src="uploads/gallery/<?= htmlspecialchars($image['imagine']) ?>" width="100" alt="<?= htmlspecialchars($image['titlu']) ?>">
                                <br>
                                <input type="file" name="imagine" accept="image/*">
                            </td>
                            <td><input type="text" name="link_pagina" value="<?= htmlspecialchars($image['link_pagina']) ?>" required></td>
                            <td>
                                <input type="hidden" name="id" value="<?= $image['id'] ?>">
                                <input type="submit" name="edit_image" value="Actualizează" class="button primary" />
                                <input type="submit" name="delete_image" value="Șterge" class="button" onclick="return confirm('Ești sigur că vrei să ștergi această imagine?');" style="background-color:#c0392b; color:white; margin-top:5px;" />
                            </td>
                        </form>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

</div>

</body>
</html>