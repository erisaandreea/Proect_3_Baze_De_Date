<?php
session_start();

// Verificăm dacă utilizatorul este autentificat și are rolul de admin
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] != 'admin') {
    header("Location: index.php");
    exit();
}

$xmlFile = "xml/users.xml";
$xml = simplexml_load_file($xmlFile);

// Verificăm dacă s-a trimis formularul de editare a rolului
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_role'])) {
    foreach ($_POST['user_id'] as $key => $user_id) {
        $new_role = $_POST['new_role'][$key];

        foreach ($xml->user as $user) {
            if ((string)$user->id == $user_id) {
                $user->rol = $new_role;
                break;
            }
        }
    }
    $xml->asXML($xmlFile);
    echo "<script>alert('Rolurile utilizatorilor au fost actualizate cu succes!'); window.location.href='admin.php';</script>";
}

// Ștergerea tabloului utilizatorului
if (isset($_GET['delete_artwork_id'])) {
    $delete_id = $_GET['delete_artwork_id'];

    foreach ($xml->user as $user) {
        if ((string)$user->id == $delete_id) {
            if (!empty($user->artwork_filename)) {
                $file_path = 'uploads/artwork/' . (string)$user->artwork_filename;
                if (file_exists($file_path)) {
                    unlink($file_path);
                }
                $user->artwork_filename = "";
                $xml->asXML($xmlFile);
            }
            break;
        }
    }
    echo "<script>alert('Tabloul utilizatorului a fost șters cu succes!'); window.location.href='manage_users.php';</script>";
}

// Ștergerea utilizatorului
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $i = 0;

    foreach ($xml->user as $user) {
        if ((string)$user->id == $delete_id) {
            unset($xml->user[$i]);
            $xml->asXML($xmlFile);
            echo "<script>alert('Utilizatorul a fost șters cu succes!'); window.location.href='manage_users.php';</script>";
            exit();
        }
        $i++;
    }
    echo "<script>alert('Eroare la ștergerea utilizatorului!');</script>";
}

// Reîncărcăm XML după modificări
$xml = simplexml_load_file($xmlFile);
?>

<!DOCTYPE HTML>
<html>
<head>
    <title>Gestionare Utilizatori - Admin</title>
    <link rel="stylesheet" href="assets/css/main.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <noscript><link rel="stylesheet" href="assets/css/noscript.css" /></noscript>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        /* Stilizare butoane mici */
        .small-button {
            padding: 5px 10px;
            font-size: 12px;
            margin: 3px;
        }
        /* Stilizare pentru butonul "Salvează" */
        .button-container {
            margin-top: 20px;
            text-align: center;
        }
    </style>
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
                <h1>Gestionare Utilizatori</h1>
                <p>Vizualizați și editați utilizatorii înregistrați pe site.</p>
            </div>
        </section>

        <!-- Tabelul Utilizatorilor -->
        <section id="admin-content" class="wrapper style2 fade-up">
            <div class="inner">
                <h2>Utilizatori Activ</h2>

                <form method="POST" action="manage_users.php">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nume</th>
                                <th>Email</th>
                                <th>Rol</th>
                                <th>Tablou</th>
                                <th>Acțiuni</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($xml->user as $row): ?>
                                <tr>
                                    <td><input type='hidden' name='user_id[]' value='<?= $row->id ?>'><?= $row->id ?></td>
                                    <td><?= $row->nume ?></td>
                                    <td><?= $row->email ?></td>
                                    <td>
                                        <select name='new_role[]'>
                                            <option value='user' <?= ($row->rol == 'user' ? 'selected' : '') ?>>user</option>
                                            <option value='admin' <?= ($row->rol == 'admin' ? 'selected' : '') ?>>admin</option>
                                        </select>
                                    </td>
                                    <td>
                                        <?php if (!empty($row->artwork_filename)): ?>
                                            <img src='uploads/artwork/<?= $row->artwork_filename ?>' style='width: 100px;'>
                                        <?php else: ?>
                                            Nu există poză
                                        <?php endif; ?>
                                    </td>
                                    <td class='action-buttons'>
                                        <?php if (!empty($row->artwork_filename)): ?>
                                            <a href='manage_users.php?delete_artwork_id=<?= $row->id ?>' class='button small-button' onclick='return confirm("Sigur vrei să ștergi tabloul?")'>Șterge T</a>
                                        <?php endif; ?>
                                        <a href='manage_users.php?delete_id=<?= $row->id ?>' class='button small-button' onclick='return confirm("Sigur vrei să ștergi acest utilizator?")'>Șterge U</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <div class="button-container">
                        <button type="submit" name="update_role" class="button small-button">Salvează Modificările</button>
                    </div>
                </form>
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