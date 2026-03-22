<?php
session_start();

$xml = simplexml_load_file("xml/users.xml");

if (isset($_COOKIE['remember_token'])) {
    $token = $_COOKIE['remember_token'];

    foreach ($xml->user as $user) {
        if ((string)$user->remember_token === $token) {
            $user->remember_token = "";
            break;
        }
    }

    $xml->asXML("xml/users.xml");
}

session_unset();
session_destroy();

setcookie('remember_token', '', time() - 3600, '/');

header("Location: index.php");
exit();
?>