<?php
require "dati_generali.php";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function scrivi($messaggio)
{
    echo "<p>" . htmlspecialchars($messaggio) . "</p>\n";
}

function nuovo_documento($radice, $dtd)
{
    $implementazione = new DOMImplementation();
    $tipo = $implementazione->createDocumentType($radice, "", $dtd);
    $doc = $implementazione->createDocument("", "", $tipo);
    $doc->encoding = "UTF-8";
    $doc->formatOutput = true;
    $doc->appendChild($doc->createElement($radice));
    return $doc;
}

function aggiungi_testo($doc, $genitore, $nome, $testo)
{
    $elemento = $doc->createElement($nome);
    $elemento->appendChild($doc->createTextNode($testo));
    $genitore->appendChild($elemento);
}

function salva_e_controlla($doc, $nome_file, $cartella)
{
    $percorso = $cartella . $nome_file;
    $doc->save($percorso);

    $nome_dtd = $doc->doctype->systemId;
    $percorso_dtd = str_replace("\\", "/", realpath($cartella . $nome_dtd));
    $testo = file_get_contents($percorso);
    $testo = str_replace('SYSTEM "' . $nome_dtd . '"', 'SYSTEM "file:///' . ltrim($percorso_dtd, "/") . '"', $testo);

    libxml_use_internal_errors(true);
    $verifica = new DOMDocument();
    $verifica->loadXML($testo, LIBXML_DTDLOAD);
    $valido = $verifica->validate();
    scrivi($nome_file . ($valido ? " creato e valido rispetto alla DTD." : " creato ma NON valido rispetto alla DTD."));
    foreach (array_slice(libxml_get_errors(), 0, 5) as $errore) {
        scrivi("   Errore: " . trim($errore->message));
    }
    libxml_clear_errors();
}

echo "<html><head><title>Installazione Mood Space Community</title></head><body>\n";
echo "<h1>Installazione Mood Space Community</h1>\n";

foreach (["diario.dtd", "bacheca.dtd", "faq.dtd"] as $dtd) {
    if (!file_exists($cartella_xml . $dtd)) {
        die("Manca il file " . $cartella_xml . $dtd);
    }
}

/* ---------- 1. Database e tabella utenti ---------- */

$conn = new mysqli($host, $utente_db, $password_db);
$conn->set_charset("utf8mb4");
$conn->query("CREATE DATABASE IF NOT EXISTS `$nome_db` CHARACTER SET utf8mb4");
$conn->select_db($nome_db);
scrivi("Database " . $nome_db . " pronto.");

$conn->query("DROP TABLE IF EXISTS utenti");
$conn->query("CREATE TABLE utenti (
    userId INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(32) NOT NULL,
    email VARCHAR(100) NOT NULL,
    ruolo ENUM('utente','admin') NOT NULL DEFAULT 'utente',
    attivo TINYINT(1) NOT NULL DEFAULT 1
)");
scrivi("Tabella utenti creata.");

// username, password in chiaro (salvata come MD5), email, ruolo, attivo
$utenti = [
    ["Admin", "admin", "admin@example.com", "admin", 1],
    ["Test", "test", "test@example.com", "utente", 1],
    ["Ash", "ash", "ash@example.com", "utente", 1],
    ["Luca", "luca", "luca@example.com", "utente", 1],
    ["Giulia", "giulia", "giulia@example.com", "utente", 1],
    ["Marco", "marco", "marco@example.com", "utente", 1],
    ["Sara", "sara", "sara@example.com", "utente", 0],
];

$inserimento = $conn->prepare("INSERT INTO utenti (username, password, email, ruolo, attivo) VALUES (?, ?, ?, ?, ?)");
foreach ($utenti as $utente) {
    [$username, $password, $email, $ruolo, $attivo] = $utente;
    $hash = md5($password);
    $inserimento->bind_param("ssssi", $username, $hash, $email, $ruolo, $attivo);
    $inserimento->execute();
}
scrivi("Inseriti " . count($utenti) . " utenti.");
$conn->close();

/* ---------- 2. diario.xml ---------- */

// username, mood, commento, data
$voci = [
    ["Ash", "calm", "Mattinata tranquilla in biblioteca, riesco a concentrarmi bene", "2026-08-03 09:40:12"],
    ["Ash", "happy", "Ho finito il compito di web, che soddisfazione", "2026-08-04 17:15:48"],
    ["Ash", "anxiety", "Troppe cose da fare questa settimana e poco tempo", "2026-08-05 22:30:05"],
    ["Luca", "happy", "Serata con gli amici dopo una settimana pesante", "2026-08-06 23:10:44"],
    ["Luca", "sad", "Mi manca casa, oggi la città mi sembra grande", "2026-08-07 18:25:31"],
    ["Giulia", "love", "Messaggio inaspettato da una persona speciale, giornata migliore", "2026-08-08 14:02:19"],
    ["Test", "sad", "Non so bene perché ma oggi ero giù, forse solo una di quelle giornate", "2026-08-09 11:22:36"],
    ["Test", "anxiety", "Esame vicino e la testa che corre mille pensieri al minuto, tipico", "2026-08-09 11:22:56"],
    ["Test", "happy", "Giornata di sole e una lunga passeggiata", "2026-08-10 16:05:27"],
    ["Ash", "love", "Chiamata lunga con la famiglia, mi ha fatto sentire a casa", "2026-08-11 20:48:09"],
    ["Marco", "fear", "Domani ho il colloquio e non riesco a smettere di pensarci", "2026-08-12 21:37:52"],
    ["Ash", "calm", "Un tè e un po' di musica prima di dormire", "2026-08-13 23:15:40"],
];

$doc = nuovo_documento("diario", "diario.dtd");
foreach ($voci as $numero => $dati) {
    [$username, $mood, $commento, $data] = $dati;
    $voce = $doc->createElement("voce");
    $voce->setAttribute("id", "v" . ($numero + 1));
    $voce->setAttribute("username", $username);
    aggiungi_testo($doc, $voce, "mood", $mood);
    aggiungi_testo($doc, $voce, "commento", $commento);
    aggiungi_testo($doc, $voce, "data", $data);
    $doc->documentElement->appendChild($voce);
}
salva_e_controlla($doc, "diario.xml", $cartella_xml);

/* ---------- 3. bacheca.xml ---------- */

// id, username, stato, mood, testo, data, giudizi [username, aiuto, supporto], commenti [id, username, stato, testo, data]
$posts = [
    ["p1", "Test", "normale", "anxiety",
        "Esame tra pochi giorni e non riesco a staccare la testa. Qualcuno ha un trucco per calmarsi prima di studiare?",
        "2026-09-02 21:14:05",
        [["Ash", "4", "si"], ["Admin", "5", "no"]],
        [["c1", "Ash", "normale", "Respirazione lenta e una pausa di dieci minuti ogni ora: a me aiuta.", "2026-09-02 21:30:40"]]],
    ["p2", "Ash", "segnalato", "angry",
        "Oggi sono davvero arrabbiato con tutti.",
        "2026-09-03 09:05:12",
        [["Test", null, "si"]],
        []],
    ["p3", "Ash", "normale", "calm",
        "Da quando faccio una camminata di mezz'ora dopo pranzo riesco a studiare con più calma. Consiglio a tutti di provare.",
        "2026-09-04 14:20:11",
        [["Admin", "5", "no"], ["Test", "4", "no"], ["Luca", "4", "si"], ["Giulia", "5", "si"], ["Marco", null, "si"]],
        [["c2", "Luca", "normale", "Provato oggi, funziona davvero. Grazie per l'idea!", "2026-09-04 18:02:33"]]],
    ["p4", "Luca", "normale", "sad",
        "Quando salto una giornata di studio mi sento in colpa tutto il giorno. Come fate a staccare senza sensi di colpa?",
        "2026-09-05 20:41:09",
        [["Ash", "5", "si"], ["Admin", "4", "no"]],
        [["c3", "Giulia", "normale", "Io mi do un orario preciso per finire e poi basta: quello che non ho fatto lo faccio domani.", "2026-09-05 21:03:50"],
         ["c4", "Test", "segnalato", "Basta lamentarsi, studia e smettila.", "2026-09-05 21:15:02"]]],
    ["p5", "Giulia", "normale", "happy",
        "Ho passato l'esame di Analisi con un bel voto! Dopo settimane di ansia mi sento leggera.",
        "2026-09-06 12:30:45",
        [["Test", "3", "no"], ["Luca", null, "si"], ["Ash", "4", "no"]],
        []],
    ["p6", "Marco", "normale", "fear",
        "Ho paura di non riuscire a finire la tesina in tempo. Come vi organizzate con le scadenze?",
        "2026-09-07 08:55:19",
        [["Ash", "5", "si"], ["Giulia", "4", "no"]],
        [["c5", "Admin", "normale", "Dividi il lavoro in piccoli passi settimanali e fissa una scadenza interna ogni venerdì.", "2026-09-07 10:12:28"],
         ["c6", "Luca", "normale", "Io scrivo ogni sera tre cose da fare il giorno dopo, mi aiuta a non perdere il filo.", "2026-09-07 11:40:03"]]],
    ["p7", "Test", "normale", "love",
        "Oggi ho passato il pomeriggio con la famiglia e mi sono sentito grato per le persone che ho vicino.",
        "2026-09-08 19:10:37",
        [["Giulia", null, "si"]],
        []],
];

$doc = nuovo_documento("bacheca", "bacheca.dtd");
foreach ($posts as $dati) {
    [$id, $username, $stato, $mood, $testo, $data, $giudizi, $commenti] = $dati;
    $post = $doc->createElement("post");
    $post->setAttribute("id", $id);
    $post->setAttribute("username", $username);
    $post->setAttribute("stato", $stato);
    aggiungi_testo($doc, $post, "mood", $mood);
    aggiungi_testo($doc, $post, "testo", $testo);
    aggiungi_testo($doc, $post, "data", $data);
    foreach ($giudizi as $giudizio_dati) {
        [$autore, $aiuto, $supporto] = $giudizio_dati;
        $giudizio = $doc->createElement("giudizio");
        $giudizio->setAttribute("username", $autore);
        if ($aiuto !== null) {
            $giudizio->setAttribute("aiuto", $aiuto);
        }
        $giudizio->setAttribute("supporto", $supporto);
        $post->appendChild($giudizio);
    }
    foreach ($commenti as $commento_dati) {
        [$id_commento, $autore, $stato_commento, $testo_commento, $data_commento] = $commento_dati;
        $commento = $doc->createElement("commento");
        $commento->setAttribute("id", $id_commento);
        $commento->setAttribute("username", $autore);
        $commento->setAttribute("stato", $stato_commento);
        aggiungi_testo($doc, $commento, "testo", $testo_commento);
        aggiungi_testo($doc, $commento, "data", $data_commento);
        $post->appendChild($commento);
    }
    $doc->documentElement->appendChild($post);
}
salva_e_controlla($doc, "bacheca.xml", $cartella_xml);

/* ---------- 4. faq.xml ---------- */

// id, categoria, origine (null se la FAQ non viene da un post), domanda, risposta
$faqs = [
    ["f1", "uso del sito", null,
        "Come faccio a pubblicare un mood in bacheca?",
        "Dalla pagina Bacheca scegli “Nuovo post”, seleziona il mood e scrivi il testo."],
    ["f2", "gestione dei mood", "p1",
        "Qualcuno ha un trucco per calmarsi prima di studiare?",
        "Respirazione lenta e una pausa di dieci minuti ogni ora: a me aiuta."],
    ["f3", "uso del sito", null,
        "Come scrivo un nuovo mood nel mio diario?",
        "Scegli “Nuovo mood” dal menu, seleziona il mood e scrivi un breve commento."],
    ["f4", "gestione dei mood", null,
        "Posso eliminare una voce del mio diario?",
        "Sì, dallo Storico premi “Elimina” accanto alla voce e conferma. La voce sparisce definitivamente."],
    ["f5", "privacy e community", null,
        "Chi può vedere le voci del mio diario?",
        "Solo tu. In bacheca finisce soltanto ciò che decidi di pubblicare."],
    ["f6", "privacy e community", null,
        "Come funziona la reputazione?",
        "È una media pesata dei giudizi ricevuti sui tuoi post, da 1 a 5, e si aggiorna ogni volta che apri il profilo."],
    ["f7", "privacy e community", null,
        "Cosa succede se segnalo un contenuto?",
        "Il contenuto non viene più mostrato agli altri utenti finché l'amministratore decide se rimuoverlo o ripristinarlo."],
];

$doc = nuovo_documento("faqs", "faq.dtd");
foreach ($faqs as $dati) {
    [$id, $categoria, $origine, $domanda, $risposta] = $dati;
    $faq = $doc->createElement("faq");
    $faq->setAttribute("id", $id);
    $faq->setAttribute("categoria", $categoria);
    if ($origine !== null) {
        $faq->setAttribute("origine", $origine);
    }
    aggiungi_testo($doc, $faq, "domanda", $domanda);
    aggiungi_testo($doc, $faq, "risposta", $risposta);
    $doc->documentElement->appendChild($faq);
}
salva_e_controlla($doc, "faq.xml", $cartella_xml);

echo "<p><strong>Installazione completata.</strong></p>\n";
echo "</body></html>\n";
?>