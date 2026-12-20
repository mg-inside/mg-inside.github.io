
<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Richiesta non valida.");
}

// Recupera i dati
$nome = trim($_POST["nome"] ?? "");
$cognome = trim($_POST["cognome"] ?? "");
$classe = trim($_POST["classe"] ?? "");
$sezione = trim($_POST["tipo"] ?? "");
$messaggio = trim($_POST["messaggio"] ?? "");

// Controlla i campi
if (!$nome || !$cognome || !$classe || !$sezione || !$messaggio) {
    exit("Compila tutti i campi.");
}

// Destinatario
$destinatario = "mg.inside.genova@gmail.com";

// Oggetto
$oggetto = "$nome $cognome - $classe - $sezione";

// Corpo della mail
$corpo = "Nuovo articolo ricevuto!\n\n";
$corpo .= "Nome: $nome\n";
$corpo .= "Cognome: $cognome\n";
$corpo .= "Classe: $classe\n";
$corpo .= "Sezione: $sezione\n\n";
$corpo .= "ARTICOLO:\n\n";
$corpo .= $messaggio;

// Mittente fisso del sito
$mittente = "noreply@TUODOMINIO.IT";

$headers = "From: $mittente\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// Invio
if (mail($destinatario, 
         mb_encode_mimeheader($oggetto, "UTF-8"),
         $corpo,
         $headers)) {

    echo "<h2>Articolo inviato correttamente!</h2>";
    echo "<p>Grazie per il tuo contributo.</p>";

} else {

    echo "<h2>Errore durante l'invio.</h2>";
    echo "<p>Riprova più tardi.</p>";

}

?>