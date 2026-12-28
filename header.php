<?php
require_once "funzioni.php";

$voci_visitatore = [
    ["index.php", "Home"],
    ["cosa_e.php", "Cos'è Mood Space"],
    ["faq.php", "FAQ"],
    ["login.php", "Login"],
    ["registrati.php", "Registrati"],
];
$voci_utente = [
    ["index.php", "Home"],
    ["cosa_e.php", "Cos'è Mood Space"],
    ["faq.php", "FAQ"],
    ["nuovo_mood.php", "Nuovo mood"],
    ["storico.php", "Storico"],
    ["bacheca.php", "Bacheca"],
    ["profilo.php", "Profilo"],
];
$voci_admin = [
    ["moderazione.php", "Moderazione"],
    ["gestione_faq.php", "Gestione FAQ"],
    ["gestione_utenti.php", "Gestione utenti"],
];
$voce_logout = [["logout.php", "Logout"]];

$ruolo = ruolo_corrente();
if ($ruolo == "admin") {
    $menu = array_merge($voci_utente, $voci_admin, $voce_logout);
} elseif ($ruolo == "utente") {
    $menu = array_merge($voci_utente, $voce_logout);
} else {
    $menu = $voci_visitatore;
}
$pagina_corrente = basename($_SERVER["PHP_SELF"]);
?>
<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo pulisci($titolo); ?> - Mood Space Community</title>
<link rel="stylesheet" href="css/stile.css">
</head>
<body>
<header>
    <h1>Mood Space Community</h1>
    <nav>
        <ul>
<?php foreach ($menu as $voce) { ?>
            <li><a href="<?php echo $voce[0]; ?>"<?php if ($voce[0] == $pagina_corrente) { echo ' class="attiva"'; } ?>><?php echo pulisci($voce[1]); ?></a></li>
<?php } ?>
        </ul>
    </nav>
</header>
<main>