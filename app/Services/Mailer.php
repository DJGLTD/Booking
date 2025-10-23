<?php
namespace App\Services;
use PHPMailer\PHPMailer\PHPMailer;

class Mailer {
  public static function send($to, $subject, $html){
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = getenv('SMTP_HOST');
    $mail->Port = (int)getenv('SMTP_PORT') ?: 587;
    $mail->SMTPAuth = true;
    $mail->Username = getenv('SMTP_USER');
    $mail->Password = getenv('SMTP_PASS');
    $mail->SMTPSecure = getenv('SMTP_SECURE') ?: 'tls';
    $from = getenv('SMTP_FROM') ?: getenv('SMTP_USER');
    if (str_contains($from, '<')){
      preg_match('/(.*)<(.*)>/', $from, $m);
      $mail->setFrom(trim($m[2]), trim($m[1]));
    } else {
      $mail->setFrom($from);
    }
    $mail->addAddress($to);
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body = $html;
    $mail->AltBody = strip_tags($html);
    $mail->send();
  }
}
