<?php

require_once __DIR__ . '/../models/DespachoModel.php';
require_once __DIR__ . '/../models/FiscaliaModel.php';

class DespachoController
{
    private DespachoModel $model;
    private FiscaliaModel $fiscaliaModel;

    public function __construct()
    {
        $this->model = new DespachoModel();
        $this->fiscaliaModel = new FiscaliaModel();
    }

    public function index(): void
    {
        $despachos = $this->model->getAll();
        $fiscalias = $this->fiscaliaModel->getActive();
        $editDespacho = null;

        if (isset($_GET['edit'])) {
            $editDespacho = $this->model->findById((int) $_GET['edit']);
        }

        require __DIR__ . '/../views/despachos/index.php';
    }

    public function store(): void
    {
        $saved = $this->model->create($_POST);
        $this->flashAndRedirect(
            $saved,
            'Despacho registrado correctamente.',
            'No se pudo registrar el despacho.'
        );
    }

    public function update(): void
    {
        $updated = $this->model->update((int) $_POST['id'], $_POST);
        $this->flashAndRedirect(
            $updated,
            'Despacho actualizado correctamente.',
            'No se pudo actualizar el despacho.'
        );
    }

    public function delete(): void
    {
        $deleted = $this->model->delete((int) ($_GET['id'] ?? 0));
        $this->flashAndRedirect(
            $deleted,
            'Despacho eliminado correctamente.',
            'No se pudo eliminar el despacho. Verifique relaciones existentes.'
        );
    }

    public function getByFiscalia(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        $fiscaliaId = (int) ($_GET['fiscalia_id'] ?? 0);
        echo json_encode($this->model->getByFiscalia($fiscaliaId));
        exit;
    }

    private function flashAndRedirect(bool $success, string $successMessage, string $errorMessage): void
    {
        $_SESSION['flash'] = [
            'type' => $success ? 'success' : 'danger',
            'message' => $success ? $successMessage : $errorMessage,
        ];

        header('Location: index.php?controller=despacho&action=index');
        exit;
    }
}
