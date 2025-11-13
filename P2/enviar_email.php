<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';
$email = $_POST['email'] ?? '';

Function enviarEmailSucesso($user) {
    date_default_timezone_set('america/Sao_Paulo');
    $datahora = date("d/m/Y H:i:s");

    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'renanfe1015@gmail.com';
        $mail->Password   = 'swxy usfg ldhu mzlr';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = 465;
        $mail->CharSet = 'UTF-8';

        //remetente e destinatário
        $mail->setFrom('renanfe1015@gmail.com', 'Remetente');
        $mail->addAddress('marcos.sousa12@fatec.sp.gov.br', 'Destinatário');

        $mail->isHTML(true);
        $mail->Subject = 'Login Bem Sucedido';
        $mail->Body    = "login feito com sucesso para o usuário: $user em $datahora";
        $mail->AltBody = 'Este é um e-mail de teste enviado usando PHPMailer';

        $mail->send();
    } catch (Exception $e) {
        error_log("erro ao enviar: {$mail->ErrorInfo}");
    }
}


Function enviarRecuperacao($user) {
    date_default_timezone_set('america/Sao_Paulo');
    $datahora = date("d/m/Y H:i:s");

    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'renanfe1015@gmail.com';
        $mail->Password   = 'swxy usfg ldhu mzlr';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = 465;
        $mail->CharSet = 'UTF-8';

        //remetente e destinatário
        $mail->setFrom('renanfe1015@gmail.com', 'Renan Felix');
        $mail->addAddress('marcos.sousa12@fatec.sp.gov.br', 'Destinatário');

        $mail->isHTML(true);
        $mail->Subject = 'Codigo de Recuperação';
        $mail->Body    = 'Usuario: renan@gmail.com, Senha temporária: Fatec2025SI';
        $mail->AltBody = 'Usuario: renan@gmail.com, Senha temporária: Fatec2025SI';

        $mail->send();
    } catch (Exception $e) {
        // Mais seguro e informativo para debug
        error_log('PHPMailer error: ' . $e->getMessage());
        echo "Erro ao enviar e-mail: " . htmlspecialchars($e->getMessage());
    }
}

?>