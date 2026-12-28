<?php
require "funzioni.php";

if (e_autenticato()) {
    header("Location: index.php");
    exit;
}

$errore = "";
$username = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $conferma = $_POST["conferma"];

    if ($username == "" || $email == "" || $password == "" || $conferma == "") {
        $errore = "Compila tutti i campi.";
    } elseif ($password != $conferma) {
        $errore = "Le due password non coincidono.";
    } else {
        $conn = connetti_db();
        $controllo = $conn->prepare("SELECT userId FROM utenti WHERE username = ?");
        $controllo->bind_param("s", $username);
        $controllo->execute();
        $controllo->store_result();
        if ($controllo->num_rows > 0) {
            $errore = "Username già presente: scegline un altro.";
        } else {
            $hash = md5($password);
            $inserimento = $conn->prepare("INSERT INTO utenti (username, password, email, ruolo, attivo) VALUES (?, ?, ?, 'utente', 1)");
            $inserimento->bind_param("sss", $username, $hash, $email);
            $inserimento->execute();
            $conn->close();
            header("Location: login.php?registrato=1");
            exit;
        }
        $conn->close();
    }
}

$titolo = "Registrazione";
require "header.php";
?>
<h2>Registrazione</h2>
<?php if ($errore != "") { ?>
<p class="errore"><?php echo pulisci($errore); ?></p>
<?php } ?>
<form method="post" action="registrati.php">
    <p>
        <label for="username">Username</label>
        <input type="text" id="username" name="username" maxlength="50" value="<?php echo pulisci($username); ?>">
    </p>
    <p>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" maxlength="100" value="<?php echo pulisci($email); ?>">
    </p>
    <p>
        <label for="password">Password</label>
        <input type="password" id="password" name="password">
    </p>
    <p>
        <label for="conferma">Conferma password</label>
        <input type="password" id="conferma" name="conferma">
    </p>
    <p><input type="submit" value="Registrati"></p>
</form>
<?php require "footer.php"; ?>