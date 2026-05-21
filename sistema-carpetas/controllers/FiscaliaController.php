<?php

require_once __DIR__ . '/../models/FiscaliaModel.php';

class FiscaliaController
{
    private FiscaliaModel $model;

    public function __construct()
    {
        $this->model = new FiscaliaModel();
    }

    public function index(): void
    {
        $fiscalias = $this->model->getAll();
        $editFiscalia = null;

        if (isset($_GET['edit'])) {
            $editFiscalia = $this->model->findById((int) $_GET['edit']);
        }

        require __DIR__ . '/../views/fiscalias/index.php';
    }

    public function store(): void
    {
        $saved = $this->model->create($_POST);
        $this->flashAndRedirect(
            $saved,
            'Fiscalía registrada correctamente.',
            'No se pudo registrar la fiscalía.'
        );
    }

    public function update(): void
    {
        $updated = $this->model->update((int) $_POST['id'], $_POST);
        $this->flashAndRedirect(
            $updated,
            'Fiscalía actualizada correctamente.',
            'No se pudo actualizar la fiscalía.'
        );
    }

    public function delete(): void
    {
        $deleted = $this->model->delete((int) ($_GET['id'] ?? 0));
        $this->flashAndRedirect(
            $deleted,
            'Fiscalía eliminada correctamente.',
            'No se pudo eliminar la fiscalía. Verifique relaciones existentes.'
        );
    }

    private function flashAndRedirect(bool $success, string $successMessage, string $errorMessage): void
    {
        $_SESSION['flash'] = [
            'type' => $success ? 'success' : 'danger',
            'message' => $success ? $successMessage : $errorMessage,
        ];

        header('Location: index.php?controller=fiscalia&action=index');
        exit;
    }
}
