<?php

require_once __DIR__ . '/../models/PrestamoModel.php';
require_once __DIR__ . '/../models/CarpetaModel.php';
require_once __DIR__ . '/../services/EmailService.php';

class PrestamoController
{
    private PrestamoModel $model;
    private CarpetaModel $carpetaModel;
    private EmailService $emailService;

    public function __construct()
    {
        $this->model = new PrestamoModel();
        $this->carpetaModel = new CarpetaModel();
        $this->emailService = new EmailService();
    }

    public function create(): void
    {
        require __DIR__ . '/../views/prestamos/create.php';
    }

    public function store(): void
    {
        $saved = $this->model->create($_POST, $this->getUsuario());
        $this->flashAndRedirect(
            $saved,
            'Préstamo registrado correctamente.',
            'No se pudo registrar el préstamo.'
        );
    }

    public function reporte(): void
    {
        $prestamos = $this->model->getActivosReporte();
        $alertSummary = $this->verificarAlertas($prestamos);
        require __DIR__ . '/../views/prestamos/reporte.php';
    }

    public function buscarCarpeta(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        $numero = trim($_GET['nro_carpeta_fiscal'] ?? '');
        echo json_encode($this->model->findByNumeroCarpeta($numero));
        exit;
    }

    private function verificarAlertas(array $prestamos): array
    {
        $summary = ['enviados' => 0, 'fallidos' => 0];

        foreach ($prestamos as $prestamo) {
            $dias = (int) $prestamo['dias_transcurridos'];

            if ($dias >= 10 && (int) $prestamo['correo_alerta_10_enviado'] === 0) {
                $sent = $this->emailService->enviarRecordatorio(
                    $prestamo['correo_electronico'],
                    $prestamo['nro_carpeta_fiscal'],
                    $dias
                );
                if ($sent) {
                    $this->model->markAlertSent((int) $prestamo['id'], 10);
                    $summary['enviados']++;
                } else {
                    $summary['fallidos']++;
                }
                continue;
            }

            if ($dias >= 5 && (int) $prestamo['correo_alerta_5_enviado'] === 0) {
                $sent = $this->emailService->enviarRecordatorio(
                    $prestamo['correo_electronico'],
                    $prestamo['nro_carpeta_fiscal'],
                    $dias
                );
                if ($sent) {
                    $this->model->markAlertSent((int) $prestamo['id'], 5);
                    $summary['enviados']++;
                } else {
                    $summary['fallidos']++;
                }
            }
        }

        return $summary;
    }

    private function getUsuario(): string
    {
        return $_SESSION['usuario'] ?? 'ADMINISTRADOR SISTEMA';
    }

    private function flashAndRedirect(bool $success, string $successMessage, string $errorMessage): void
    {
        $_SESSION['flash'] = [
            'type' => $success ? 'success' : 'danger',
            'message' => $success ? $successMessage : $errorMessage,
        ];

        header('Location: index.php?controller=prestamo&action=reporte');
        exit;
    }
}
