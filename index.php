<?php
require "funzioni.php";
$titolo = "Home";
require "header.php";
?>
<h2>Benvenuto in Mood Space Community</h2>
<?php if (e_autenticato()) { ?>
<p>Ciao, <?php echo pulisci($_SESSION["username"]); ?>!</p>
<?php } ?>
<p>Mood Space Community è un luogo dove tenere il diario dei tuoi stati d'animo e, se vuoi, condividerli con altre persone per ricevere supporto e confrontarti.</p>
<p>Il tuo diario resta sempre privato: nella bacheca comune finisce solo ciò che decidi tu di pubblicare.</p>
<?php if (e_autenticato()) { ?>
<p>Puoi <a href="nuovo_mood.php">scrivere un nuovo mood</a>, rileggere il tuo <a href="storico.php">storico</a> oppure visitare la <a href="bacheca.php">bacheca</a>.</p>
<?php } else { ?>
<p>Per cominciare <a href="registrati.php">registrati</a> oppure, se hai già un account, fai il <a href="login.php">login</a>.</p>
<?php } ?>
<p>Hai dei dubbi? Trovi le risposte alle domande più comuni nelle <a href="faq.php">FAQ</a>.</p>
<?php require "footer.php"; ?>