<?php
require "funzioni.php";
richiedi_admin();

$conn = connetti_db();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["userId"]) && isset($_POST["nuovo_stato"])) {
    $id = (int) $_POST["userId"];
    $nuovo_stato = (int) $_POST["nuovo_stato"];
    if ($nuovo_stato == 0 || $nuovo_stato == 1) {
        $modifica = $conn->prepare("UPDATE utenti SET attivo = ? WHERE userId = ? AND username <> ?");
        $modifica->bind_param("iis", $nuovo_stato, $id, $_SESSION["username"]);
        $modifica->execute();
    }
    header("Location: gestione_utenti.php");
    exit;
}

$elenco = $conn->query("SELECT userId, username, email, ruolo, attivo FROM utenti ORDER BY userId");
$utenti = $elenco->fetch_all(MYSQLI_ASSOC);
$conn->close();

$titolo = "Gestione utenti";
require "header.php";
?>
<h2>Gestione utenti</h2>
<table>
    <tr>
        <th>Username</th>
        <th>Email</th>
        <th>Ruolo</th>
        <th>Stato</th>
        <th>Azione</th>
    </tr>
<?php foreach ($utenti as $utente) { ?>
    <tr>
        <td><?php echo pulisci($utente["username"]); ?></td>
        <td><?php echo pulisci($utente["email"]); ?></td>
        <td><?php echo pulisci($utente["ruolo"]); ?></td>
        <td><?php echo $utente["attivo"] == 1 ? "attivo" : "disattivato"; ?></td>
        <td>
<?php if ($utente["username"] != $_SESSION["username"]) { ?>
            <form method="post" action="gestione_utenti.php" onsubmit="return confirm('Vuoi cambiare lo stato di questo account?');">
                <input type="hidden" name="userId" value="<?php echo $utente["userId"]; ?>">
                <input type="hidden" name="nuovo_stato" value="<?php echo $utente["attivo"] == 1 ? 0 : 1; ?>">
                <input type="submit" value="<?php echo $utente["attivo"] == 1 ? "Disattiva" : "Attiva"; ?>">
            </form>
<?php } ?>
        </td>
    </tr>
<?php } ?>
</table>
<?php require "footer.php"; ?>