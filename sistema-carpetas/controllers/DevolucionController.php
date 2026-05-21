<?php

require_once __DIR__ . '/../models/DevolucionModel.php';
require_once __DIR__ . '/../models/CarpetaModel.php';
require_once __DIR__ . '/../models/PrestamoModel.php';

class DevolucionController
{
    private DevolucionModel $model;
    private CarpetaModel $carpetaModel;
    private PrestamoModel $prestamoModel;

    public function __construct()
    {
        $this->model = new DevolucionModel();
        $this->carpetaModel = new CarpetaModel();
        $this->prestamoModel = new PrestamoModel();
    }

    public function index(): void
    {
        $carpetasPrestadas = $this->carpetaModel->getPrestadas();
        $carpetaSeleccionada = null;
        $prestamoActivo = null;

        if (!empty($_GET['carpeta_id'])) {
            $carpetaSeleccionada = $this->carpetaModel->findById((int) $_GET['carpeta_id']);
            $prestamoActivo = $this->prestamoModel->findActiveByCarpetaId((int) $_GET['carpeta_id']);
        }

        require __DIR__ . '/../views/devoluciones/index.php';
    }

    public function store(): void
    {
        if (empty($_POST['verificado'])) {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'Debe marcar la verificación para completar la devolución.',
            ];
            header('Location: index.php?controller=devolucion&action=index&carpeta_id=' . (int) $_POST['carpeta_id']);
            exit;
        }

        $saved = $this->model->create($_POST, $this->getUsuario());
        $this->flashAndRedirect(
            $saved,
            'Devolución registrada correctamente.',
            'No se pudo registrar la devolución.'
        );
    }

    public function reporte(): void
    {
        $devoluciones = $this->model->getReporte();
        require __DIR__ . '/../views/devoluciones/reporte.php';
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

        header('Location: index.php?controller=devolucion&action=reporte');
        exit;
    }
}
