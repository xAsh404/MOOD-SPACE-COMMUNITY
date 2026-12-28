<?php
session_start();
date_default_timezone_set("Europe/Rome");
require_once "dati_generali.php";

function connetti_db()
{
    global $host, $utente_db, $password_db, $nome_db;
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli($host, $utente_db, $password_db, $nome_db);
    $conn->set_charset("utf8mb4");
    return $conn;
}

function e_autenticato()
{
    return isset($_SESSION["username"]);
}

function ruolo_corrente()
{
    if (e_autenticato()) {
        return $_SESSION["ruolo"];
    }
    return "visitatore";
}

function richiedi_login()
{
    if (!e_autenticato()) {
        header("Location: login.php");
        exit;
    }
}

function richiedi_admin()
{
    richiedi_login();
    if ($_SESSION["ruolo"] != "admin") {
        header("Location: index.php");
        exit;
    }
}

function pulisci($testo)
{
    return htmlspecialchars($testo, ENT_QUOTES, "UTF-8");
}

function elenco_mood()
{
    return ["happy", "calm", "sad", "angry", "love", "anxiety", "fear"];
}

function carica_xml($nome_file)
{
    global $cartella_xml;
    $doc = new DOMDocument();
    $doc->preserveWhiteSpace = false;
    $doc->formatOutput = true;
    $doc->load($cartella_xml . $nome_file);
    return $doc;
}

function salva_xml($doc, $nome_file)
{
    global $cartella_xml;
    $doc->save($cartella_xml . $nome_file);
}

function prossimo_id($doc, $nome_elemento, $prefisso)
{
    $massimo = 0;
    foreach ($doc->getElementsByTagName($nome_elemento) as $elemento) {
        $numero = (int) substr($elemento->getAttribute("id"), strlen($prefisso));
        if ($numero > $massimo) {
            $massimo = $numero;
        }
    }
    return $prefisso . ($massimo + 1);
}

function aggiungi_testo($doc, $genitore, $nome, $testo)
{
    $elemento = $doc->createElement($nome);
    $elemento->appendChild($doc->createTextNode($testo));
    $genitore->appendChild($elemento);
}
function emoji_mood($nome)
{
    $emoji = [
        "happy" => "😊",
        "calm" => "😌",
        "sad" => "😢",
        "angry" => "😠",
        "love" => "🥰",
        "anxiety" => "😰",
        "fear" => "😨",
    ];
    return $emoji[$nome];
}
?>