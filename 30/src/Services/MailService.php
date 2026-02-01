<?php
namespace PHP30\Services;

use PHPMailer\PHPMailer\PHPMailer;

class MailService
{
	public $mail;

	public function __construct()
	{

		$mailer = new PHPMailer();
		$mailer->isSMTP();
		$mailer->Host = $_ENV['MAILTRAP_HOST'];
		$mailer->SMTPAuth = true;  
		$mailer->Username = $_ENV['MAILTRAP_USERNAME'];
		$mailer->Password = $_ENV['MAILTRAP_PASSWORD'];
		$mailer->Port = $_ENV['MAILTRAP_PORT'];

		$this->mail=$mailer;

	}

    public function sendMail(string $subject, string $tekst, bool $isHtml = false): void
    {
        try {
            $this->mail->setFrom('igortest@mail.com', 'Igor PHPSkola');
            $this->mail->addAddress('test@inbox.mailtrap.io');

            if ($isHtml) {
                $this->mail->isHTML(true);
            }

            $this->mail->Subject = $subject;
            $this->mail->Body    = $tekst;

            $this->mail->send();
        } catch (Exception $e) {
            throw new \RuntimeException(
                'Mail error: ' . $this->mail->ErrorInfo
            );
        }
    }



}


