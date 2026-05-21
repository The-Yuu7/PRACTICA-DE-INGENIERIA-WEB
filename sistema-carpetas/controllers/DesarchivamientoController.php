<?php

require_once __DIR__ . '/../models/DesarchivamientoModel.php';
require_once __DIR__ . '/../models/CarpetaModel.php';

class DesarchivamientoController
{
    private DesarchivamientoModel $model;
    private CarpetaModel $carpetaModel;

    public function __construct()
    {
        $this->model = new DesarchivamientoModel();
        $this->carpetaModel = new CarpetaModel();
    }

    public function index(): void
    {
        $busqueda = trim($_GET['nro_carpeta_fiscal'] ?? '');
        $carpeta = null;
        $puedeDesarchivar = false;

        if ($busqueda !== '') {
            $carpeta = $this->carpetaModel->findByNumero($busqueda);
            $puedeDesarchivar = $carpeta ? $this->carpetaModel->canDesarchivar($carpeta) : false;
        }

        require __DIR__ . '/../views/desarchivamiento/index.php';
    }

    public function store(): void
    {
        $saved = $this->model->create($_POST, $this->getUsuario());
        $_SESSION['flash'] = [
            'type' => $saved ? 'success' : 'danger',
            'message' => $saved
                ? 'Desarchivamiento registrado correctamente.'
                : 'No se pudo registrar el desarchivamiento. Verifique que la carpeta esté en estado válido.',
        ];

        header('Location: index.php?controller=desarchivamiento&action=index');
        exit;
    }

    private function getUsuario(): string
    {
        return $_SESSION['usuario'] ?? 'ADMINISTRADOR SISTEMA';
    }
}
