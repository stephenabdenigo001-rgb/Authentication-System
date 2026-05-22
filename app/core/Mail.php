<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Mail
{
    public static function send($to, $subject, $body)
    {
        $mail = new PHPMailer(true);

        try {

            $mail->isSMTP();

            $mail->Host       = MAIL_HOST;
            $mail->SMTPAuth   = true;

            $mail->Username   = MAIL_USERNAME;
            $mail->Password   = MAIL_PASSWORD;

            $mail->SMTPSecure = 'tls';
            $mail->Port       = MAIL_PORT;

            $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);

            $mail->addAddress($to);

            $mail->isHTML(true);

            $mail->Subject = $subject;
            $mail->Body    = $body;

            return $mail->send();

        } catch (Exception $e) {

            echo $mail->ErrorInfo;
        }
    }
}