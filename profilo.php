<?php
require "funzioni.php";
richiedi_login();

$conn = connetti_db();
$ricerca = $conn->prepare("SELECT username, email, ruolo FROM utenti WHERE username = ?");
$ricerca->bind_param("s", $_SESSION["username"]);
$ricerca->execute();
$utente = $ricerca->get_result()->fetch_assoc();
$conn->close();

$diario = carica_xml("diario.xml");
$numero_voci = 0;
foreach ($diario->getElementsByTagName("voce") as $voce) {
    if ($voce->getAttribute("username") == $_SESSION["username"]) {
        $numero_voci++;
    }
}

$bacheca = carica_xml("bacheca.xml");
$numero_post = 0;
$numero_giudizi = 0;
foreach ($bacheca->getElementsByTagName("post") as $post) {
    if ($post->getAttribute("username") == $_SESSION["username"]) {
        $numero_post++;
        $numero_giudizi += $post->getElementsByTagName("giudizio")->length;
    }
}

$titolo = "Profilo";
require "header.php";
?>
<h2>Il tuo profilo</h2>
<table>
    <tr><th>Username</th><td><?php echo pulisci($utente["username"]); ?></td></tr>
    <tr><th>Email</th><td><?php echo pulisci($utente["email"]); ?></td></tr>
    <tr><th>Ruolo</th><td><?php echo pulisci($utente["ruolo"]); ?></td></tr>
    <tr><th>Reputazione</th><td>in costruzione</td></tr>
</table>

<h3>Riepilogo</h3>
<table>
    <tr><th>Voci del diario</th><td><?php echo $numero_voci; ?></td></tr>
    <tr><th>Post pubblicati</th><td><?php echo $numero_post; ?></td></tr>
    <tr><th>Giudizi ricevuti</th><td><?php echo $numero_giudizi; ?></td></tr>
</table>
<?php require "footer.php"; ?>