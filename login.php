<?php
require "funzioni.php";

if (e_autenticato()) {
    header("Location: index.php");
    exit;
}

$errore = "";
$username = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $hash = md5($_POST["password"]);

    $conn = connetti_db();
    $ricerca = $conn->prepare("SELECT username, ruolo, attivo FROM utenti WHERE username = ? AND password = ?");
    $ricerca->bind_param("ss", $username, $hash);
    $ricerca->execute();
    $utente = $ricerca->get_result()->fetch_assoc();
    $conn->close();

    if ($utente == null) {
        $errore = "Credenziali non valide";
    } elseif ($utente["attivo"] == 0) {
        $errore = "Account disattivato";
    } else {
        session_regenerate_id(true);
        $_SESSION["username"] = $utente["username"];
        $_SESSION["ruolo"] = $utente["ruolo"];
        header("Location: index.php");
        exit;
    }
}

$titolo = "Login";
require "header.php";
?>
<h2>Login</h2>
<?php if (isset($_GET["registrato"])) { ?>
<p class="conferma">Registrazione completata: ora puoi fare il login.</p>
<?php } ?>
<?php if ($errore != "") { ?>
<p class="errore"><?php echo pulisci($errore); ?></p>
<?php } ?>
<form method="post" action="login.php">
    <p>
        <label for="username">Username</label>
        <input type="text" id="username" name="username" maxlength="50" value="<?php echo pulisci($username); ?>">
    </p>
    <p>
        <label for="password">Password</label>
        <input type="password" id="password" name="password">
    </p>
    <p><input type="submit" value="Login"></p>
</form>
<?php require "footer.php"; ?>