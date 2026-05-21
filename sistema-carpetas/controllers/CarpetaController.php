<?php

require_once __DIR__ . '/../models/CarpetaModel.php';
require_once __DIR__ . '/../models/FiscaliaModel.php';
require_once __DIR__ . '/../models/DespachoModel.php';
require_once __DIR__ . '/../models/HistoricoModel.php';

class CarpetaController
{
    private CarpetaModel $model;
    private FiscaliaModel $fiscaliaModel;
    private DespachoModel $despachoModel;
    private HistoricoModel $historicoModel;

    public function __construct()
    {
        $this->model = new CarpetaModel();
        $this->fiscaliaModel = new FiscaliaModel();
        $this->despachoModel = new DespachoModel();
        $this->historicoModel = new HistoricoModel();
    }

    public function index(): void
    {
        $filters = [
            'nro_carpeta' => $_GET['nro_carpeta'] ?? '',
            'fiscalia_id' => $_GET['fiscalia_id'] ?? '',
            'despacho_id' => $_GET['despacho_id'] ?? '',
            'estado' => $_GET['estado'] ?? '',
            'fecha_desde' => $_GET['fecha_desde'] ?? '',
            'fecha_hasta' => $_GET['fecha_hasta'] ?? '',
        ];

        $carpetas = $this->model->getAll($filters);
        $fiscalias = $this->fiscaliaModel->getActive();
        $despachos = !empty($filters['fiscalia_id'])
            ? $this->despachoModel->getByFiscalia((int) $filters['fiscalia_id'])
            : [];

        require __DIR__ . '/../views/carpetas/index.php';
    }

    public function create(): void
    {
        $fiscalias = $this->fiscaliaModel->getActive();
        require __DIR__ . '/../views/carpetas/create.php';
    }

    public function store(): void
    {
        $saved = $this->model->create($_POST, $this->getUsuario());
        $this->flashAndRedirect(
            $saved,
            'Carpeta fiscal registrada correctamente.',
            'No se pudo registrar la carpeta fiscal.'
        );
    }

    public function historico(): void
    {
        $carpetaId = (int) ($_GET['id'] ?? 0);
        $carpeta = $this->model->findById($carpetaId);
        $historicos = $this->historicoModel->getByCarpeta($carpetaId);
        require __DIR__ . '/../views/carpetas/historico.php';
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

        header('Location: index.php?controller=carpeta&action=index');
        exit;
    }
}
