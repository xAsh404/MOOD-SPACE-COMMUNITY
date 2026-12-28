<?php
require "funzioni.php";
richiedi_login();

$errore = "";
$confermato = false;
$mood = "";
$commento = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mood = $_POST["mood"];
    $commento = trim($_POST["commento"]);

    if ($mood == "" || $commento == "") {
        $errore = "Scegli un mood e scrivi un commento.";
    } elseif (!in_array($mood, elenco_mood())) {
        $errore = "Il mood scelto non è tra quelli previsti.";
    } else {
        $doc = carica_xml("diario.xml");
        $voce = $doc->createElement("voce");
        $voce->setAttribute("id", prossimo_id($doc, "voce", "v"));
        $voce->setAttribute("username", $_SESSION["username"]);
        aggiungi_testo($doc, $voce, "mood", $mood);
        aggiungi_testo($doc, $voce, "commento", $commento);
        aggiungi_testo($doc, $voce, "data", date("Y-m-d H:i:s"));
        $doc->documentElement->appendChild($voce);
        salva_xml($doc, "diario.xml");
        $confermato = true;
    }
}

$titolo = "Nuovo mood";
require "header.php";
?>
<h2>Nuovo mood</h2>
<p>Benvenuto nel tuo spazio: scegli il mood che ti somiglia e scrivi cosa ti passa per la testa.</p>
<?php if ($confermato) { ?>
<p class="conferma">Il tuo mood è stato salvato nel diario. <a href="storico.php">Vai allo storico</a></p>
<?php } ?>
<?php if ($errore != "") { ?>
<p class="errore"><?php echo pulisci($errore); ?></p>
<?php } ?>
<form method="post" action="nuovo_mood.php">
    <p>
        <label for="mood">Come ti senti?</label>
        <select id="mood" name="mood">
            <option value="">-- scegli un mood --</option>
<?php foreach (elenco_mood() as $voce_mood) { ?>
            <option value="<?php echo $voce_mood; ?>"<?php if ($voce_mood == $mood && !$confermato) { echo " selected"; } ?>><?php echo emoji_mood($voce_mood) . " " . $voce_mood; ?></option>
<?php } ?>
        </select>
    </p>
    <p>
        <label for="commento">Commento</label>
        <textarea id="commento" name="commento" placeholder="Scrivi qui cosa ti passa per la testa..."><?php if (!$confermato) { echo pulisci($commento); } ?></textarea>
    </p>
    <p><input type="submit" value="Salva nel diario"></p>
</form>
<?php require "footer.php"; ?>