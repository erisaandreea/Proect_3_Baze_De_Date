<?php
session_start();

libxml_use_internal_errors(true);

$xmlDoc = new DOMDocument();
$xmlDoc->validateOnParse = true;
$xmlDoc->load('xml/users.xml');

if ($xmlDoc->validate()) {
    $xslDoc = new DOMDocument();
    $xslDoc->load('xml/users.xsl');

    $xmlDoc2 = new DOMDocument();
    $xmlDoc2->load('xml/users.xml');

    $proc = new XSLTProcessor();
    $proc->importStylesheet($xslDoc);
    $proc->transformToXML($xmlDoc2);
} else {
    echo "XML is NOT valid against DTD!";
}

libxml_clear_errors();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nume = trim($_POST['nume']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $recaptcha_response = $_POST['g-recaptcha-response'];

    if (!$nume || !$email || !$password) {
        header("Location: get.php?error=" . urlencode("Completează toate câmpurile."));
        exit();
    }

    $recaptcha_secret = "6LcqFiIrAAAAAJ4ndiFp04IFH1lRdEw75eQazGkj";
    if (!$recaptcha_response) {
        header("Location: get.php?error=" . urlencode("Completează verificarea CAPTCHA."));
        exit();
    }

    $url = "https://www.google.com/recaptcha/api/siteverify?secret={$recaptcha_secret}&response={$recaptcha_response}";
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $response = curl_exec($ch);
    curl_close($ch);

    $captcha = json_decode($response);

    if (!$captcha->success) {
        header("Location: get.php?error=" . urlencode("Verificarea reCAPTCHA a eșuat. Încearcă din nou."));
        exit();
    }

    $xmlFile = "xml/users.xml";
    $xml = simplexml_load_file($xmlFile);

    $user_gasit = null;
    foreach ($xml->user as $user) {
        if ((string)$user->email === $email) {
            $user_gasit = $user;
            break;
        }
    }

    if ($user_gasit) {
        if (password_verify($password, (string)$user_gasit->password)) {
            $_SESSION['user_id'] = (string)$user_gasit->id;
            $_SESSION['email']   = (string)$user_gasit->email;
            $_SESSION['nume']    = (string)$user_gasit->nume;
            $_SESSION['rol']     = (string)$user_gasit->rol;

            if (isset($_POST['rememberMe'])) {
                $remember_token = bin2hex(random_bytes(16));
                $user_gasit->remember_token = $remember_token;
                $xml->asXML($xmlFile);
                setcookie("remember_token", $remember_token, time() + (30 * 24 * 60 * 60), "/");
            }

            if ($_SESSION['rol'] == 'admin') {
                header("Location: admin.php");
            } else {
                header("Location: pagina1.php");
            }
            exit();
        } else {
            header("Location: get.php?error=" . urlencode("Parola este greșită."));
            exit();
        }
    } else {
        $nou = $xml->addChild("user");
        $maxId = 0;
        foreach ($xml->user as $u) {
            $id = (int)$u->id;
            if ($id > $maxId) $maxId = $id;
        }

        $nou->addChild("id", $maxId + 1);
        $nou->addChild("nume", htmlspecialchars($nume));
        $nou->addChild("email", htmlspecialchars($email));
        $nou->addChild("password", password_hash($password, PASSWORD_DEFAULT));
        $nou->addChild("rol", "user");
        $nou->addChild("remember_token", "");
        $nou->addChild("artwork_filename");

        $profil = $nou->addChild("profil", "Vezi profil");
        $profil->addAttribute("xlink:type", "simple", "http://www.w3.org/1999/xlink");
        $profil->addAttribute("xlink:href", "pagina1.php", "http://www.w3.org/1999/xlink");

        if (isset($_POST['rememberMe'])) {
            $remember_token = bin2hex(random_bytes(16));
            $nou->remember_token = $remember_token;
            setcookie("remember_token", $remember_token, time() + (30 * 24 * 60 * 60), "/");
        }

        $xml->asXML($xmlFile);

        $dom = new DOMDocument("1.0");
        $dom->preserveWhiteSpace = false;
        $dom->formatOutput = true;
        $dom->load($xmlFile);
        $dom->save($xmlFile);

        $_SESSION['user_id'] = (string)$nou->id;
        $_SESSION['email']   = $email;
        $_SESSION['nume']    = $nume;
        $_SESSION['rol']     = 'user';

        header("Location: pagina1.php");
        exit();
    }
}
?>