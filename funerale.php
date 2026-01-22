<?php
$proprietario = $_POST['proprietario'];
$animale = $_POST['animale'];
$servizio = $_POST['servizio'];
$data = $_POST['data'];
$note = $_POST['note'];

$to = "info@eternazampa.it";
$subject = "Nuova prenotazione funerale – Eterna Zampa";

$message = "
Nuova prenotazione ricevuta:

Proprietario: $proprietario
Animale: $animale
Servizio: $servizio
Data richiesta: $data
Note: $note
";

mail($to, $subject, $message);

/* EMAIL DI CONFERMA AL CLIENTE */
$subject_cliente = "Conferma prenotazione – Eterna Zampa";
$messaggio_cliente = "
Gentile $proprietario,

abbiamo ricevuto la sua richiesta per il servizio funebre dedicato a $animale.

La contatteremo a breve per confermare ogni dettaglio e accompagnarla con la massima discrezione e rispetto.

Non è sola/o in questo momento.

Un caro saluto,
Eterna Zampa
Servizi funebri per animali
";

mail($_POST['email'], $subject_cliente, $messaggio_cliente);

echo \"<h2>Prenotazione inviata correttamente</h2><p>La contatteremo al più presto.</p>\";
?>
<form action="funerale.php" method="POST">
<?php
$proprietario = $_POST['proprietario'];
$animale = $_POST['animale'];
$servizio = $_POST['servizio'];
$data = $_POST['data'];
$email = $_POST['email'];
$note = $_POST['note'];

$to = "info@eternazampa.it";
$subject = "Nuova prenotazione funerale – Eterna Zampa";
$message = "Proprietario: $proprietario\nAnimale: $animale\nServizio: $servizio\nData: $data\nNote: $note";

mail($to, $subject, $message);

/* conferma al cliente */
$subject_cliente = "Conferma prenotazione – Eterna Zampa";
$message_cliente = "Gentile $proprietario,\n\nAbbiamo ricevuto la sua richiesta per $animale.\nLa contatteremo a breve.\n\nEterna Zampa";

mail($email, $subject_cliente, $message_cliente);

echo "<h2>Prenotazione inviata correttamente</h2><p>Controlli la sua email per conferma.</p>";
?>
