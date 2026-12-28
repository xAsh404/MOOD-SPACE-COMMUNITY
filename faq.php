<?php
require "funzioni.php";

$doc = new DOMDocument();
$doc->load($cartella_xml . "faq.xml");
$faqs = $doc->getElementsByTagName("faq");

$categorie = [];
foreach ($faqs as $faq) {
    $categoria = $faq->getAttribute("categoria");
    if (!in_array($categoria, $categorie)) {
        $categorie[] = $categoria;
    }
}

$scelta = "tutte";
if (isset($_GET["categoria"])) {
    $scelta = $_GET["categoria"];
}

$titolo = "FAQ";
require "header.php";
?>
<h2>FAQ</h2>
<p>
    Categorie:
<?php if ($scelta == "tutte") { ?>
    <strong>tutte</strong>
<?php } else { ?>
    <a href="faq.php">tutte</a>
<?php } ?>
<?php foreach ($categorie as $categoria) { ?>
    |
<?php if ($categoria == $scelta) { ?>
    <strong><?php echo pulisci($categoria); ?></strong>
<?php } else { ?>
    <a href="faq.php?categoria=<?php echo urlencode($categoria); ?>"><?php echo pulisci($categoria); ?></a>
<?php } ?>
<?php } ?>
</p>
<?php
$mostrate = 0;
foreach ($categorie as $categoria) {
    if ($scelta != "tutte" && $scelta != $categoria) {
        continue;
    }
    echo "<h3>" . pulisci($categoria) . "</h3>\n";
    foreach ($faqs as $faq) {
        if ($faq->getAttribute("categoria") != $categoria) {
            continue;
        }
        $domanda = $faq->getElementsByTagName("domanda")->item(0)->textContent;
        $risposta = $faq->getElementsByTagName("risposta")->item(0)->textContent;
        echo "<div class=\"scheda\">\n";
        echo "<h4>" . pulisci($domanda) . "</h4>\n";
        echo "<p>" . pulisci($risposta) . "</p>\n";
        echo "</div>\n";
        $mostrate++;
    }
}
if ($mostrate == 0) {
    echo "<p>Nessuna FAQ disponibile</p>\n";
}
require "footer.php";
?>