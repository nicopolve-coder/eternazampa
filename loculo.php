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
