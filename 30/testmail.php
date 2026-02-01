<?php


require_once "vendor/autoload.php";
$dotenv = \Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

use PHPMailer\PHPMailer\PHPMailer;

$mailer = new PHPMailer();
$mailer->isSMTP();
$mailer->Host = $_ENV['MAILTRAP_HOST'];
$mailer->SMTPAuth = true;  
$mailer->Username = $_ENV['MAILTRAP_USERNAME'];
$mailer->Password = $_ENV['MAILTRAP_PASSWORD'];
$mailer->Port = $_ENV['MAILTRAP_PORT'];

$mailer->setFrom('igortest@mail.com', 'Igor PHPSkola');
$mailer->addAddress('test@inbox.mailtrap.io');
$mailer->isHTML(true);
$mailer->Subject = 'Test mail';
$mailer->Body = "Dear <br>This is my mail <br>Sent from school";
$mailer->AltBody = "This is my alt text";

$filepath = realpath('pdf_files/invoice.pdf');



if (!file_exists($filepath)) {
    echo "GREŠKA: Fajl ne postoji na putanji: " . $filepath;
    exit;
}

echo "Fajl pronađen! Veličina: " . filesize($filepath) . " bytes<br>";

$mailer->addAttachment($filepath, 'reservation.pdf');

if(!$mailer->send()) {
    echo 'Greška: ' . $mailer->ErrorInfo;
} else {
    echo 'Mail poslat!';
}




?>