<?php
require "funzioni.php";
richiedi_login();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["elimina"])) {
    $doc = carica_xml("diario.xml");
    foreach ($doc->getElementsByTagName("voce") as $voce) {
        if ($voce->getAttribute("id") == $_POST["elimina"] && $voce->getAttribute("username") == $_SESSION["username"]) {
            $voce->parentNode->removeChild($voce);
            salva_xml($doc, "diario.xml");
            break;
        }
    }
    header("Location: storico.php");
    exit;
}

$doc = carica_xml("diario.xml");
$voci = [];
foreach ($doc->getElementsByTagName("voce") as $voce) {
    if ($voce->getAttribute("username") == $_SESSION["username"]) {
        $voci[] = [
            "id" => $voce->getAttribute("id"),
            "mood" => $voce->getElementsByTagName("mood")->item(0)->textContent,
            "commento" => $voce->getElementsByTagName("commento")->item(0)->textContent,
            "data" => $voce->getElementsByTagName("data")->item(0)->textContent,
        ];
    }
}
usort($voci, function ($a, $b) {
    return strcmp($b["data"], $a["data"]);
});

$contatori = [];
foreach ($voci as $voce) {
    if (!isset($contatori[$voce["mood"]])) {
        $contatori[$voce["mood"]] = 0;
    }
    $contatori[$voce["mood"]]++;
}

$titolo = "Storico";
require "header.php";
?>
<h2>Il tuo storico</h2>
<?php if (count($voci) == 0) { ?>
<p>Il tuo diario è ancora vuoto: <a href="nuovo_mood.php">scrivi il tuo primo mood</a>.</p>
<?php } else { ?>
<p>
    Voci totali: <strong><?php echo count($voci); ?></strong>
<?php foreach (elenco_mood() as $nome_mood) { ?>
<?php if (isset($contatori[$nome_mood])) { ?>
    | <?php echo $nome_mood; ?> <strong><?php echo $contatori[$nome_mood]; ?></strong>
<?php } ?>
<?php } ?>
</p>
<?php foreach ($voci as $voce) { ?>
<div class="scheda">
    <p><span class="mood"><?php echo pulisci($voce["mood"]); ?></span> <span class="dettagli"><?php echo pulisci($voce["data"]); ?></span></p>
    <p><?php echo pulisci($voce["commento"]); ?></p>
    <form method="post" action="storico.php" onsubmit="return confirm('Vuoi eliminare questa voce?');">
        <input type="hidden" name="elimina" value="<?php echo pulisci($voce["id"]); ?>">
        <input type="submit" class="elimina" value="Elimina">
    </form>
</div>
<?php } ?>
<?php } ?>
<?php require "footer.php"; ?>