<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once 'vendor/autoload.php';
define('DEV_MODE', true);// set to false when doing real email

function sendResetEmail($toEmail, $link){
  // for local testing we write the link to a file instead of emailing
  if(DEV_MODE){
    file_put_contents(__DIR__. '/reset-links.log',date('c')."$toEmail $link \n", FILE_APPEND);
    return true;
  }

  $mail = new PHPMailer(true);
  try{
    $mail->isSMTP();
    $mail->Host     = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username ='youraddress@gmail.com';
    $mail->Password = 'your-16-char-app-password';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       =587;

    $mail->setFrom('youraddress@gmail.com','My app');
    $mail->addAddress($toEmail);
    $mail->isHTML(true);
    $mail->Subject = 'reset your password';
    $mail->Body    ="<p> we received a request to reset your password. </p>
                    <p><a href=\"$link\"> Click here to choose a new password</a></p>
                    <p>This link expires in 1 hour. if you didn't ask for this, ignore this email. </p>";
    $mail->AltBody = "reset your password: $link (expires in 1 hour) ";
    $mail->send();
    return true;                
                    
  }catch(Exception $e){
    error_log('Mail error: '. $mail->ErrorInfo);
    return false;
  }
}