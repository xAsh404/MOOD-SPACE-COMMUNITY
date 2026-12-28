<?php
require "funzioni.php";
$titolo = "Cos'è Mood Space";
require "header.php";
?>
<h2>Cos'è Mood Space</h2>
<p>Mood Space è un'applicazione web per tenere un diario privato dei propri stati d'animo. Mood Space Community la estende con uno spazio condiviso, dove ci si può confrontare con gli altri utenti.</p>

<h3>Come funziona il diario</h3>
<p>Ogni voce del diario associa un mood a un breve commento libero. I mood disponibili sono sette: happy, calm, sad, angry, love, anxiety e fear. Ogni voce riporta anche la data e l'ora in cui è stata scritta.</p>
<p>Il diario è personale: solo chi lo scrive può vedere le proprie voci, rileggerle nello storico ed eliminarle.</p>

<h3>Come funziona la bacheca</h3>
<p>Quando lo desidera, un utente può pubblicare un mood nella bacheca comune, scrivendo un racconto oppure una domanda rivolta alla comunità. Gli altri utenti possono rispondere con dei commenti e dare un giudizio al post: un punteggio di aiuto da 1 a 5 e/o un segnale di supporto.</p>
<p>In base ai giudizi ricevuti, ogni utente ha una reputazione. Se un contenuto risulta inappropriato, può essere segnalato e un amministratore decide se rimuoverlo.</p>

<h3>Le FAQ</h3>
<p>Le domande più frequenti, divise per categoria, sono raccolte nella pagina <a href="faq.php">FAQ</a>, visibile a tutti.</p>
<?php require "footer.php"; ?>