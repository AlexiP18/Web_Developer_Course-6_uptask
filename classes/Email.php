<?php 

namespace Classes;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Email {
    protected $email;
    protected $nombre;
    protected $token;

    public function __construct($email, $nombre, $token)
    {
        $this->email = $email;
        $this->nombre = $nombre;
        $this->token = $token;

    }

    public function enviarConfirmacion() {
        $mail = $this->configurarMailer();
        $mail->Subject = 'Confirma tu Cuenta';

        $mail->isHTML(TRUE);
        $mail->CharSet = 'UTF-8';

        $appUrl = rtrim($this->getEnv('APP_URL', 'http://localhost:3000'), '/');
        $token = rawurlencode((string) $this->token);

        $contenido = '<html>';
        $contenido .= "<p><strong>Hola " . $this->nombre . "</strong> Has Creado tu cuenta en UpTask, solo debes confirmarla en el siguiente enlace</p>";
        $contenido .= "<p>Presiona aquí: <a href='{$appUrl}/confirmar?token={$token}'>Confirmar Cuenta</a></p>";
        $contenido .= "<p>Si tu no creaste esta cuenta, puedes ignorar este mensaje</p>";
        $contenido .= '</html>';

        $mail->Body = $contenido;


        // Enviar el email
        try {
            $mail->send();
        } catch (Exception $e) {
            error_log('Error al enviar correo de confirmación: ' . $e->getMessage());
        }
    }


    public function enviarInstrucciones() {
        $mail = $this->configurarMailer();
        $mail->Subject = 'Reestablece tu Password';

        $mail->isHTML(TRUE);
        $mail->CharSet = 'UTF-8';

        $appUrl = rtrim($this->getEnv('APP_URL', 'http://localhost:3000'), '/');
        $token = rawurlencode((string) $this->token);

        $contenido = '<html>';
        $contenido .= "<p><strong>Hola " . $this->nombre . "</strong> Parece que has olvidado tu password, sigue el siguiente enlace para recuperarlo</p>";
        $contenido .= "<p>Presiona aquí: <a href='{$appUrl}/reestablecer?token={$token}'>Reestablecer Password</a></p>";
        $contenido .= "<p>Si tu no creaste esta cuenta, puedes ignorar este mensaje</p>";
        $contenido .= '</html>';

        $mail->Body = $contenido;


        // Enviar el email
        try {
            $mail->send();
        } catch (Exception $e) {
            error_log('Error al enviar correo de recuperación: ' . $e->getMessage());
        }
    }

    private function configurarMailer(): PHPMailer {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = $this->getEnv('SMTP_HOST', 'smtp.sendgrid.net');
        $mail->SMTPAuth = true;
        $mail->Port = (int) $this->getEnv('SMTP_PORT', '587');
        $mail->Username = $this->getEnv('SMTP_USER', 'apikey');
        $mail->Password = $this->getEnv('SMTP_PASS', '');

        $smtpSecure = $this->getEnv('SMTP_SECURE', 'tls');
        if ($smtpSecure !== '') {
            $mail->SMTPSecure = $smtpSecure;
        }

        $fromEmail = $this->getEnv('MAIL_FROM_ADDRESS', 'cuentas@uptask.com');
        $fromName = $this->getEnv('MAIL_FROM_NAME', 'UpTask');
        $mail->setFrom($fromEmail, $fromName);
        $mail->addAddress($this->email, $this->nombre);

        return $mail;
    }

    private function getEnv(string $key, string $default = ''): string {
        $value = $_ENV[$key] ?? getenv($key);
        if ($value === false || $value === null || $value === '') {
            return $default;
        }

        return (string) $value;
    }
}
