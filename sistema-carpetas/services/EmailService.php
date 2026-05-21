<?php

if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
}

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

class EmailService
{
    public const SMTP_HOST = 'smtp.gmail.com';
    public const SMTP_PORT = 587;
    public const SMTP_USER = 'tu_correo@gmail.com';
    public const SMTP_PASS = 'tu_clave_de_aplicacion';
    public const SMTP_FROM = 'tu_correo@gmail.com';
    public const SMTP_FROM_NAME = 'Archivo Central';

    public function enviarRecordatorio(string $correo, string $nroCarpeta, int $dias): bool
    {
        if (!class_exists(PHPMailer::class)) {
            return false;
        }

        $mailer = new PHPMailer(true);

        try {
            $mailer->isSMTP();
            $mailer->Host = self::SMTP_HOST;
            $mailer->SMTPAuth = true;
            $mailer->Username = self::SMTP_USER;
            $mailer->Password = self::SMTP_PASS;
            $mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mailer->Port = self::SMTP_PORT;
            $mailer->CharSet = 'UTF-8';

            $mailer->setFrom(self::SMTP_FROM, self::SMTP_FROM_NAME);
            $mailer->addAddress($correo);
            $mailer->isHTML(true);
            $mailer->Subject = 'Recordatorio: Devolución de Carpeta Fiscal ' . $nroCarpeta;
            $mailer->Body = $this->buildBody($nroCarpeta, $dias);
            $mailer->AltBody = sprintf(
                'La carpeta fiscal %s tiene %d días transcurridos desde su préstamo. Se solicita su pronta devolución.',
                $nroCarpeta,
                $dias
            );

            return $mailer->send();
        } catch (Exception $exception) {
            return false;
        }
    }

    private function buildBody(string $nroCarpeta, int $dias): string
    {
        $urgencia = $dias >= 10 ? 'URGENTE' : 'Recordatorio';

        return sprintf(
            '<div style="font-family: Arial, sans-serif; color: #1f2937;">
                <h2 style="color: #0f172a;">%s de devolución</h2>
                <p>La carpeta fiscal <strong>%s</strong> registra <strong>%d días</strong> desde su préstamo.</p>
                <p>Por favor coordinar la devolución al Archivo Central a la brevedad.</p>
                <p style="margin-top: 24px;">Sistema de Control de Carpetas Fiscales - Archivo Central</p>
            </div>',
            $urgencia,
            htmlspecialchars($nroCarpeta, ENT_QUOTES, 'UTF-8'),
            $dias
        );
    }
}
