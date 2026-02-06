<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

header('Content-Type: application/json');

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'chaharlalit24@gmail.com';   // YOUR gmail
    $mail->Password   = 'msmktbsfzbbdmjsl';     // Google App Password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;

    $mail->setFrom('chaharlalit24@gmail.com', 'Pukuuu 💙');
    $mail->addAddress('preetisarkar714@gmail.com', 'My bhondu ❤️');

    $mail->isHTML(true);
    $mail->Subject = 'I Love You ❤️';
    $mail->Body = '
        <h2>Happy Valentine’s Day 💖</h2>
        <p>
          I loveeee youuuuuuuu soooooo muchhhhhhhh babyyyyyyyyyy.<br>
          You are the best thing that has ever happened to me
          I am soo sooo luck to have youuu in my lifee i will always be with youu and i will never ever do anything which makes this weak umwahhhh ✨
        </p>
        <p style="font-size:18px;">Forever yours ❤️</p>
    ';

    $mail->send();

    http_response_code(200);
    echo json_encode(['success' => true]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $mail->ErrorInfo
    ]);
}
